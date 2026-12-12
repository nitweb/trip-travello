<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelBooking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HotelCheckoutController extends Controller
{
    private const CART = 'hotel_cart';

    // Returns a safe [check in, check out, nights]
    public static function stay($checkIn, $checkOut): array
    {
        $parse = function ($value) {
            try {
                return $value ? Carbon::createFromFormat('Y-m-d', $value)->startOfDay() : null;
            } catch (\Throwable $e) {
                return null;
            }
        };

        $in = $parse($checkIn);
        $in = $in && $in->gte(today()) ? $in : today();
        $out = $parse($checkOut);
        $out = $out && $out->gt($in) ? $out : $in->copy()->addDay();

        return [$in, $out, (int) $in->diffInDays($out)];
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'hotel_id' => 'required|integer|exists:hotels,id',
            'check_in' => 'required|date_format:Y-m-d',
            'check_out' => 'required|date_format:Y-m-d',
            'rooms' => 'required|array|min:1',
            'rooms.*.qty' => 'required|integer|min:1',
            'rooms.*.persons' => 'required|integer|min:1',
        ]);

        session([self::CART => $data]);

        return redirect()->route('frontend.hotel.checkout.show');
    }

    public function show()
    {
        if (!Auth::check()) {
            session(['url.intended' => route('frontend.hotel.checkout.show')]);

            return redirect()->route('frontend.user.login')->with('error', 'Please login or register to confirm your booking');
        }

        $cart = $this->cart();

        if (!$cart) {
            return redirect()->route('frontend.hotel')->with('error', 'Please select a room first');
        }

        return view('frontend.booking.checkout', $cart);
    }

    public function confirm()
    {
        if (!Auth::check()) {
            return redirect()->route('frontend.hotel.checkout.show');
        }

        $cart = $this->cart();

        if (!$cart) {
            return redirect()->route('frontend.hotel')->with('error', 'Selected room is no longer available');
        }

        DB::transaction(function () use ($cart) {
            foreach ($cart['items'] as $item) {
                $room = $item['room'];
                $remaining = $item['persons'];

                for ($left = $item['qty']; $left > 0; $left--) {
                    $persons = (int) ceil($remaining / $left);
                    $remaining -= $persons;

                    HotelBooking::create([
                        'user_id' => Auth::id(),
                        'hotel_id' => $cart['hotel']->id,
                        'room_id' => $room->id,
                        'check_in_date' => $cart['checkIn']->toDateString(),
                        'check_out_date' => $cart['checkOut']->toDateString(),
                        'adults' => $persons,
                        'children' => 0,
                        'infants' => 0,
                        'discount_price' => $cart['hotel']->discount_price,
                        'total_price' => $room->priceFor($persons, 1, $cart['hotel']->discountPercent()) * $cart['nights'],
                    ]);
                }
            }
        });

        session()->forget(self::CART);

        return view('frontend.pages.hotel_confirmation_note');
    }

    // Prices are always calculated here, never taken from the browser
    private function cart(): ?array
    {
        $data = session(self::CART);
        $hotel = $data ? Hotel::where('status', 'active')->find($data['hotel_id']) : null;

        if (!$hotel) {
            return null;
        }

        [$checkIn, $checkOut, $nights] = self::stay($data['check_in'], $data['check_out']);
        $discount = $hotel->discountPercent();

        $items = $hotel->rooms()
            ->where('is_available', true)
            ->whereIn('id', array_keys($data['rooms']))
            ->get()
            ->map(function ($room) use ($data, $discount, $nights) {
                $line = (array) $data['rooms'][$room->id];
                $qty = min(max((int) ($line['qty'] ?? 1), 1), max((int) $room->quantity, 1));
                $persons = min(max((int) ($line['persons'] ?? 0), $room->capacity * $qty), $room->maxPersons() * $qty);

                return [
                    'room' => $room,
                    'qty' => $qty,
                    'persons' => $persons,
                    'total' => $room->priceFor($persons, $qty, $discount) * $nights,
                ];
            });

        if ($items->count() !== count($data['rooms'])) {
            return null;
        }

        $total = $items->sum('total');

        return compact('hotel', 'items', 'total', 'checkIn', 'checkOut', 'nights');
    }
}

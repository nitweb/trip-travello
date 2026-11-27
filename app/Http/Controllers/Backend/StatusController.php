<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Inc\Settings;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    protected array $modules = [
        'airlines'         => [\App\Models\Airlines::class, 'global'],
        'customer'         => [\App\Models\User::class, 'global'],
        'exclusive_offers' => [\App\Models\ExclusiveOffers::class, 'global'],
        'hotel'            => [\App\Models\Hotel::class, 'global'],
        'hotel_booking'    => [\App\Models\HotelBooking::class, 'booking'],
        'news_ticker'      => [\App\Models\NewsTicker::class, 'global'],
        'our_team'         => [\App\Models\OurTeam::class, 'global'],
        'popup_image'      => [\App\Models\PopUpImage::class, 'global'],
        'tour_package'     => [\App\Models\TourPackage::class, 'global'],
        'visa'             => [\App\Models\Visa::class, 'global'],
    ];

    public function update(Request $request)
    {
        $request->validate([
            'id'     => 'required|integer',
            'module' => 'required|in:' . implode(',', array_keys($this->modules)),
            'status' => 'required',
        ]);

        [$model, $type] = $this->modules[$request->module];
        $allowed = $type === 'booking' ? Settings::getHotelBookingStatus() : Settings::getGlobalStatus();

        if (!array_key_exists($request->status, $allowed)) {
            return back()->with('error', 'Invalid status value.');
        }

        $data = $model::findOrFail($request->id);
        $data->status = $request->status;
        $data->save();

        return back()->with('success', 'Status updated successfully.');
    }
}

<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    public function CustomerList()
    {
        $title = 'Customer List';

        $customers = User::where('role', 'user')
            ->withCount(['flightBookings', 'hotelBookings'])
            ->latest()
            ->get();

        return view('backend.customer.list', compact('title', 'customers'));
    } // End Method

    public function CustomerShow($id)
    {
        $title = 'Customer Details';

        $customer = User::where('role', 'user')
            ->with([
                'flightBookings' => fn ($q) => $q->latest(),
                'hotelBookings' => fn ($q) => $q->with(['hotel', 'room'])->latest(),
            ])
            ->findOrFail($id);

        return view('backend.customer.show', compact('title', 'customer'));
    } // End Method

    public function CustomerDelete($id)
    {
        try {
            $customer = User::where('role', 'user')->findOrFail($id);

            if ($customer->thumbnail && $customer->thumbnail !== 'user_profile.jpg' && is_file(public_path($customer->thumbnail))) {
                @unlink(public_path($customer->thumbnail));
            }

            $customer->delete();

            return redirect()->route('admin.customer.list')->with('success', 'Customer deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting customer: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong!');
        }
    } // End Method
}

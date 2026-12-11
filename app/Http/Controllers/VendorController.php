<?php

namespace App\Http\Controllers;

use App\Destination;
use App\Reservation;
use App\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $vendor = Vendor::with('destination')->where('user_id', $user->user_id)->first();
        $destinations = Destination::orderBy('destination_name')->get();

        $forecastReservations = collect();
        $expectedVisitors = 0;

        if ($vendor && $vendor->destination_id) {
            $forecastReservations = Reservation::with(['user', 'timeSlot'])
                ->where('destination_id', $vendor->destination_id)
                ->whereIn('reservation_status', ['pending', 'confirmed'])
                ->orderByDesc('booking_date')
                ->take(8)
                ->get();

            $expectedVisitors = (int) Reservation::where('destination_id', $vendor->destination_id)
                ->whereIn('reservation_status', ['pending', 'confirmed'])
                ->sum('visitor_count');
        }

        return view('vendor.dashboard', compact(
            'user',
            'vendor',
            'destinations',
            'forecastReservations',
            'expectedVisitors'
        ));
    }

    public function saveProfile(Request $request)
    {
        $data = $request->validate([
            'business_name' => 'required|string|max:140',
            'category' => 'required|string|max:60',
            'products_services' => 'required|string|max:1000',
            'contact_number' => 'required|string|max:40',
            'destination_id' => 'nullable|exists:destinations,destination_id',
        ]);

        $user = Auth::user();
        $vendor = Vendor::firstOrNew(['user_id' => $user->user_id]);
        $isNew = !$vendor->exists;

        $vendor->business_name = $data['business_name'];
        $vendor->category = $data['category'];
        $vendor->products_services = $data['products_services'];
        $vendor->contact_number = $data['contact_number'];
        $vendor->destination_id = $data['destination_id'] ?? null;
        if ($isNew) {
            $vendor->status = 'pending';
        }
        $vendor->save();

        return back()->with('success', $isNew
            ? 'Vendor registration submitted to LGU for accreditation.'
            : 'Vendor profile and services updated.');
    }
}

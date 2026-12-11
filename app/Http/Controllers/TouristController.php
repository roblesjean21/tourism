<?php

namespace App\Http\Controllers;

use App\Destination;
use App\Feedback;
use App\Reservation;
use App\TimeSlot;
use App\TouristProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TouristController extends Controller
{
    public function bookings()
    {
        $reservations = Reservation::with(['destination.images', 'timeSlot', 'arrivalRecord'])
            ->where('user_id', Auth::id())
            ->orderByDesc('booking_date')
            ->get();

        return view('tourist.bookings', compact('reservations'));
    }

    public function storeReservation(Request $request)
    {
        $data = $request->validate([
            'destination_id' => 'required|exists:destinations,destination_id',
            'slot_id' => 'required|exists:time_slots,slot_id',
            'visitor_count' => 'required|integer|min:1|max:20',
        ]);

        $destination = Destination::findOrFail($data['destination_id']);

        if ($destination->status !== 'available') {
            return back()->with('error', 'This destination is currently ' . $destination->status . ' and not accepting reservations.');
        }

        $visitorCount = (int) $data['visitor_count'];

        $result = DB::transaction(function () use ($destination, $data, $visitorCount) {
            $slot = TimeSlot::where('slot_id', $data['slot_id'])
                ->where('destination_id', $destination->destination_id)
                ->lockForUpdate()
                ->first();

            if (!$slot) {
                return ['error' => 'Selected time slot does not belong to this destination.'];
            }

            if ($slot->available_slots < $visitorCount) {
                return ['error' => 'Only ' . $slot->available_slots . ' slot(s) remain in that time window.'];
            }

            $slot->available_slots -= $visitorCount;
            $slot->save();

            $reference = 'ECO-' . date('Y') . '-' . strtoupper(Str::random(5));

            $reservation = Reservation::create([
                'user_id' => Auth::id(),
                'destination_id' => $destination->destination_id,
                'slot_id' => $slot->slot_id,
                'visitor_count' => $visitorCount,
                'total_amount' => $visitorCount * $destination->price,
                'reservation_status' => 'confirmed',
                'booking_date' => now(),
                'booking_reference' => $reference,
            ]);

            return ['reservation' => $reservation];
        });

        if (isset($result['error'])) {
            return back()->with('error', $result['error'])->withInput();
        }

        return redirect()->route('tourist.bookings')
            ->with('success', 'Reservation confirmed! Reference: ' . $result['reservation']->booking_reference);
    }

    public function cancelReservation($id)
    {
        $reservation = Reservation::where('reservation_id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!in_array($reservation->reservation_status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Only pending or confirmed bookings can be cancelled.');
        }

        DB::transaction(function () use ($reservation) {
            $slot = TimeSlot::where('slot_id', $reservation->slot_id)->lockForUpdate()->first();
            if ($slot) {
                $slot->available_slots = min($slot->capacity, $slot->available_slots + $reservation->visitor_count);
                $slot->save();
            }

            $reservation->reservation_status = 'cancelled';
            $reservation->save();
        });

        return back()->with('success', 'Booking ' . $reservation->booking_reference . ' cancelled and time slots restored.');
    }

    public function profile()
    {
        $user = Auth::user();
        $profile = $user->touristProfile ?: new TouristProfile(['user_id' => $user->user_id]);

        return view('tourist.profile', compact('user', 'profile'));
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:120',
            'contact_number' => 'nullable|string|max:40',
            'address' => 'nullable|string|max:191',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        $user = Auth::user();
        $user->full_name = $data['full_name'];
        $user->save();

        $profile = TouristProfile::firstOrNew(['user_id' => $user->user_id]);
        $profile->contact_number = $data['contact_number'] ?? $profile->contact_number;
        $profile->address = $data['address'] ?? $profile->address;

        if ($request->hasFile('profile_picture')) {
            $dir = public_path('images/profiles');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('profile_picture');
            $filename = 'profile_' . $user->user_id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $profile->profile_picture = '/images/profiles/' . $filename;
        }

        $profile->save();

        return back()->with('success', 'Your tourist profile has been updated.');
    }

    public function storeFeedback(Request $request)
    {
        $data = $request->validate([
            'destination_id' => 'required|exists:destinations,destination_id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:800',
        ]);

        Feedback::create([
            'user_id' => Auth::id(),
            'destination_id' => $data['destination_id'],
            'rating' => $data['rating'],
            'comment' => $data['comment'],
        ]);

        return back()->with('success', 'Thank you! Your visitor review has been published.');
    }
}

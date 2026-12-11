<?php

namespace App\Http\Controllers;

use App\ArrivalRecord;
use App\Destination;
use App\DestinationImage;
use App\Facility;
use App\Reservation;
use App\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DestinationManagerController extends Controller
{
    public function dashboard()
    {
        $destinations = Destination::with(['images', 'facilities', 'timeSlots'])->orderBy('destination_id')->get();
        $facilities = Facility::orderBy('facility_name')->get();
        $upcomingSlots = TimeSlot::with('destination')
            ->whereDate('slot_date', '>=', now()->toDateString())
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->take(12)
            ->get();

        $pendingReservations = Reservation::with(['user', 'destination', 'timeSlot'])
            ->whereIn('reservation_status', ['pending', 'confirmed'])
            ->orderByDesc('booking_date')
            ->take(8)
            ->get();

        $recentArrivals = ArrivalRecord::with(['user', 'destination', 'reservation'])
            ->orderByDesc('arrival_time')
            ->take(8)
            ->get();

        return view('manager.dashboard', compact(
            'destinations',
            'facilities',
            'upcomingSlots',
            'pendingReservations',
            'recentArrivals'
        ));
    }

    public function destinations()
    {
        $destinations = Destination::with(['images', 'facilities', 'timeSlots' => function ($q) {
            $q->whereDate('slot_date', '>=', now()->toDateString())->orderBy('slot_date')->orderBy('start_time');
        }])->orderBy('destination_id')->get();

        $facilities = Facility::orderBy('facility_name')->get();

        return view('manager.destinations', compact('destinations', 'facilities'));
    }

    public function storeDestination(Request $request)
    {
        $data = $request->validate([
            'destination_name' => 'required|string|max:140',
            'description' => 'required|string',
            'location' => 'required|string|max:160',
            'price' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1|max:5000',
            'status' => 'required|in:available,full,closed,maintenance',
            'category' => 'required|string|max:60',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,facility_id',
            'image_url' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|max:3072',
        ]);

        $destination = Destination::create([
            'destination_name' => $data['destination_name'],
            'description' => $data['description'],
            'location' => $data['location'],
            'price' => $data['price'],
            'capacity' => $data['capacity'],
            'status' => $data['status'],
            'category' => $data['category'],
        ]);

        if (!empty($data['facilities'])) {
            $destination->facilities()->sync($data['facilities']);
        }

        $this->attachImageIfProvided($request, $destination);

        // Create default tomorrow Morning slot so new destinations are immediately bookable
        TimeSlot::create([
            'destination_id' => $destination->destination_id,
            'slot_date' => now()->addDay()->toDateString(),
            'start_time' => '08:00:00',
            'end_time' => '12:00:00',
            'capacity' => $destination->capacity,
            'available_slots' => $destination->capacity,
        ]);

        return back()->with('success', $destination->destination_name . ' added with default opening time slot.');
    }

    public function updateDestination(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        $data = $request->validate([
            'destination_name' => 'required|string|max:140',
            'description' => 'required|string',
            'location' => 'required|string|max:160',
            'price' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1|max:5000',
            'status' => 'required|in:available,full,closed,maintenance',
            'category' => 'required|string|max:60',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,facility_id',
            'image_url' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|max:3072',
        ]);

        $destination->update([
            'destination_name' => $data['destination_name'],
            'description' => $data['description'],
            'location' => $data['location'],
            'price' => $data['price'],
            'capacity' => $data['capacity'],
            'status' => $data['status'],
            'category' => $data['category'],
        ]);

        $destination->facilities()->sync($data['facilities'] ?? []);
        $this->attachImageIfProvided($request, $destination);

        return back()->with('success', $destination->destination_name . ' updated successfully.');
    }

    public function deleteDestination($id)
    {
        $destination = Destination::findOrFail($id);
        $name = $destination->destination_name;
        $destination->delete();

        return back()->with('success', $name . ' has been removed.');
    }

    public function storeSlot(Request $request)
    {
        $data = $request->validate([
            'destination_id' => 'required|exists:destinations,destination_id',
            'slot_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'capacity' => 'required|integer|min:1|max:5000',
        ]);

        TimeSlot::create([
            'destination_id' => $data['destination_id'],
            'slot_date' => $data['slot_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'capacity' => $data['capacity'],
            'available_slots' => $data['capacity'],
        ]);

        return back()->with('success', 'New time slot published for booking.');
    }

    public function deleteSlot($id)
    {
        $slot = TimeSlot::findOrFail($id);
        $slot->delete();

        return back()->with('success', 'Time slot deleted.');
    }

    public function reservations()
    {
        $reservations = Reservation::with(['user', 'destination', 'timeSlot', 'arrivalRecord'])
            ->orderByDesc('booking_date')
            ->get();

        return view('manager.reservations', compact('reservations'));
    }

    public function updateReservationStatus(Request $request, $id)
    {
        $data = $request->validate([
            'reservation_status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $reservation = Reservation::findOrFail($id);
        $previousStatus = $reservation->reservation_status;
        $newStatus = $data['reservation_status'];

        DB::transaction(function () use ($reservation, $previousStatus, $newStatus) {
            if ($previousStatus !== 'cancelled' && $newStatus === 'cancelled') {
                $slot = TimeSlot::where('slot_id', $reservation->slot_id)->lockForUpdate()->first();
                if ($slot) {
                    $slot->available_slots = min($slot->capacity, $slot->available_slots + $reservation->visitor_count);
                    $slot->save();
                }
            } elseif ($previousStatus === 'cancelled' && $newStatus !== 'cancelled') {
                $slot = TimeSlot::where('slot_id', $reservation->slot_id)->lockForUpdate()->first();
                if ($slot) {
                    $slot->available_slots = max(0, $slot->available_slots - $reservation->visitor_count);
                    $slot->save();
                }
            }

            $reservation->reservation_status = $newStatus;
            $reservation->save();
        });

        return back()->with('success', 'Reservation ' . $reservation->booking_reference . ' marked as ' . ucfirst($newStatus) . '.');
    }

    public function arrivals()
    {
        $arrivals = ArrivalRecord::with(['user', 'destination', 'reservation'])
            ->orderByDesc('arrival_time')
            ->get();

        $activeReservations = Reservation::with(['user', 'destination', 'timeSlot'])
            ->whereIn('reservation_status', ['confirmed', 'pending'])
            ->orderByDesc('booking_date')
            ->get();

        $destinations = Destination::orderBy('destination_name')->get();

        return view('manager.arrivals', compact('arrivals', 'activeReservations', 'destinations'));
    }

    public function storeArrival(Request $request)
    {
        $data = $request->validate([
            'reservation_id' => 'nullable|exists:reservations,reservation_id',
            'destination_id' => 'required|exists:destinations,destination_id',
            'actual_visitors' => 'required|integer|min:1|max:50',
            'arrival_status' => 'required|in:checked_in,checked_out,no_show',
        ]);

        $userId = auth()->id();
        if (!empty($data['reservation_id'])) {
            $reservation = Reservation::find($data['reservation_id']);
            if ($reservation) {
                $userId = $reservation->user_id;
                $data['destination_id'] = $reservation->destination_id;
                if ($data['arrival_status'] === 'checked_in' && $reservation->reservation_status === 'pending') {
                    $reservation->reservation_status = 'confirmed';
                    $reservation->save();
                } elseif ($data['arrival_status'] === 'checked_out') {
                    $reservation->reservation_status = 'completed';
                    $reservation->save();
                }
            }
        }

        ArrivalRecord::create([
            'user_id' => $userId,
            'reservation_id' => $data['reservation_id'] ?? null,
            'destination_id' => $data['destination_id'],
            'actual_visitors' => $data['actual_visitors'],
            'arrival_time' => now(),
            'arrival_status' => $data['arrival_status'],
        ]);

        return back()->with('success', 'Visitor arrival record logged in D4 Visitor Records.');
    }

    public function updateArrivalStatus(Request $request, $id)
    {
        $data = $request->validate([
            'arrival_status' => 'required|in:checked_in,checked_out,no_show',
        ]);

        $arrival = ArrivalRecord::findOrFail($id);
        $arrival->arrival_status = $data['arrival_status'];
        $arrival->save();

        return back()->with('success', 'Arrival status updated to ' . str_replace('_', ' ', $arrival->arrival_status) . '.');
    }

    private function attachImageIfProvided(Request $request, Destination $destination): void
    {
        if ($request->hasFile('image_file')) {
            $dir = public_path('images/destinations');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('image_file');
            $filename = 'dest_' . $destination->destination_id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            DestinationImage::create([
                'destination_id' => $destination->destination_id,
                'image_path' => '/images/destinations/' . $filename,
            ]);
        } elseif ($request->filled('image_url')) {
            DestinationImage::create([
                'destination_id' => $destination->destination_id,
                'image_path' => trim($request->input('image_url')),
            ]);
        }
    }
}

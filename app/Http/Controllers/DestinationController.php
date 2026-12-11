<?php

namespace App\Http\Controllers;

use App\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'tourist') {
                return redirect()->route('workspace.destinations.index', $request->query());
            }
            if (in_array($user->role, ['admin_lgu', 'destination_manager'], true)) {
                return redirect()->route('manager.destinations');
            }
            return redirect($user->dashboardRoute());
        }

        [$destinations, $categories] = $this->queryDestinations($request);

        return view('public.destinations.index', compact('destinations', 'categories'));
    }

    public function workspaceIndex(Request $request)
    {
        [$destinations, $categories] = $this->queryDestinations($request);

        return view('workspace.destinations.index', compact('destinations', 'categories'));
    }

    public function show($id)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'tourist') {
                return redirect()->route('workspace.destinations.show', $id);
            }
            if (in_array($user->role, ['admin_lgu', 'destination_manager'], true)) {
                return redirect()->route('manager.destinations');
            }
            return redirect($user->dashboardRoute());
        }

        [$destination, $timeSlots] = $this->loadDestinationDetails($id);

        return view('public.destinations.show', compact('destination', 'timeSlots'));
    }

    public function workspaceShow($id)
    {
        [$destination, $timeSlots] = $this->loadDestinationDetails($id);

        return view('workspace.destinations.show', compact('destination', 'timeSlots'));
    }

    private function queryDestinations(Request $request): array
    {
        $query = Destination::with(['images', 'facilities', 'timeSlots', 'feedbacks']);

        if ($request->filled('q')) {
            $term = trim($request->input('q'));
            $query->where(function ($sub) use ($term) {
                $sub->where('destination_name', 'like', "%{$term}%")
                    ->orWhere('location', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('availability') && $request->input('availability') === 'available') {
            $query->where('status', 'available');
        }

        if ($request->filled('date')) {
            $date = $request->input('date');
            $query->whereHas('timeSlots', function ($slotQ) use ($date) {
                $slotQ->whereDate('slot_date', $date)->where('available_slots', '>', 0);
            });
        }

        $destinations = $query->orderBy('destination_id')->get();
        $categories = Destination::select('category')->distinct()->whereNotNull('category')->pluck('category');

        return [$destinations, $categories];
    }

    private function loadDestinationDetails($id): array
    {
        $destination = Destination::with([
            'images',
            'facilities',
            'feedbacks.user',
            'vendors' => function ($q) {
                $q->where('status', 'approved');
            },
            'safetyAlerts' => function ($q) {
                $q->where('status', 'active')->latest();
            },
        ])->findOrFail($id);

        $timeSlots = $destination->timeSlots()
            ->whereDate('slot_date', '>=', now()->toDateString())
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get();

        return [$destination, $timeSlots];
    }
}

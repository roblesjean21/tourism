@extends('layouts.dashboard')

@section('title', 'Destination Manager')
@section('page_title', 'Destination Manager Operations')
@section('page_subtitle', 'Oversee eco-destination capacities, upcoming timed-entry windows, reservations, and on-site check-ins.')

@section('header_actions')
    <a href="{{ route('manager.destinations') }}" class="btn-primary text-xs py-2 px-4">Add / Edit Destinations</a>
@endsection

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        @include('components.kpi-card', ['label' => 'Managed Sites', 'value' => $destinations->count(), 'hint' => 'D2 Destination Records'])
        @include('components.kpi-card', ['label' => 'Upcoming Windows', 'value' => $upcomingSlots->count(), 'hint' => 'Active Time_Slots'])
        @include('components.kpi-card', ['label' => 'Pending/Confirmed', 'value' => $pendingReservations->count(), 'hint' => 'D3 Reservation Queue'])
        @include('components.kpi-card', ['label' => 'Recent Arrivals', 'value' => $recentArrivals->count(), 'hint' => 'D4 Visitor Tracking'])
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Upcoming Time Slots -->
        <div class="lg:col-span-6 surface-card overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-border">
                <h2 class="text-base font-bold text-ink">Upcoming Time Slots</h2>
                <a href="{{ route('manager.destinations') }}" class="text-xs font-semibold text-eco-700 hover:underline">Manage Slots &rarr;</a>
            </div>
            <div class="divide-y divide-border">
                @forelse($upcomingSlots->take(6) as $slot)
                    <div class="px-6 py-3.5 flex items-center justify-between text-sm">
                        <div>
                            <p class="font-semibold text-ink">{{ $slot->destination ? $slot->destination->destination_name : 'Site' }}</p>
                            <p class="text-xs text-muted">{{ $slot->slot_date->format('M d, Y') }} &middot; {{ substr($slot->start_time, 0, 5) }} - {{ substr($slot->end_time, 0, 5) }}</p>
                        </div>
                        <span class="rounded-full bg-canvas border border-border px-3 py-1 text-xs font-semibold text-ink">
                            {{ $slot->available_slots }} / {{ $slot->capacity }} open
                        </span>
                    </div>
                @empty
                    <p class="p-6 text-sm text-muted">No upcoming time slots found.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Visitor Arrivals -->
        <div class="lg:col-span-6 surface-card overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-border">
                <h2 class="text-base font-bold text-ink">Recent Arrival Check-Ins (D4)</h2>
                <a href="{{ route('manager.arrivals') }}" class="text-xs font-semibold text-eco-700 hover:underline">Log Check-In &rarr;</a>
            </div>
            <div class="divide-y divide-border">
                @forelse($recentArrivals as $arr)
                    <div class="px-6 py-3.5 flex items-center justify-between text-sm">
                        <div>
                            <p class="font-semibold text-ink">{{ $arr->user ? $arr->user->full_name : 'Visitor' }} ({{ $arr->actual_visitors }} pax)</p>
                            <p class="text-xs text-muted">{{ $arr->destination ? $arr->destination->destination_name : '-' }} &middot; {{ $arr->arrival_time->format('M d, H:i') }}</p>
                        </div>
                        @include('components.status-pill', ['status' => $arr->arrival_status])
                    </div>
                @empty
                    <p class="p-6 text-sm text-muted">No arrival records yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

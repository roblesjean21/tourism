@extends('layouts.dashboard')

@section('title', 'LGU Executive Dashboard')
@section('page_title', 'Tourism Office / LGU Executive Overview')
@section('page_subtitle', 'Real-time tourist flow, eco-loop capacity compliance, vendor accreditation, and municipal reports.')

@section('header_actions')
    <a href="{{ route('lgu.reports') }}" class="btn-primary text-xs py-2 px-4">Generate Report (D6)</a>
@endsection

@section('content')
    <!-- KPI Row -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        @include('components.kpi-card', [
            'label' => 'Active Reservations',
            'value' => $totalActiveReservations,
            'hint' => $totalBookedVisitors . ' total booked visitors',
        ])
        @include('components.kpi-card', [
            'label' => 'Checked-In On Site',
            'value' => $totalCheckedInToday,
            'hint' => 'Live D4 Visitor Records',
        ])
        @include('components.kpi-card', [
            'label' => 'Accredited Vendors',
            'value' => $approvedVendorsCount,
            'hint' => $pendingVendors->count() . ' awaiting LGU approval',
        ])
        @include('components.kpi-card', [
            'label' => 'Active Safety Alerts',
            'value' => $activeAlertsCount,
            'hint' => $highCrowdDestinations->count() . ' site(s) >= 70% capacity',
        ])
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Eco-Loop Capacity & Flow Monitor -->
        <div class="lg:col-span-7 surface-card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-ink">Eco-Loop Capacity Utilization</h2>
                    <p class="text-xs text-muted">Flagged automatically at 70% (Moderate) and 90% (Near Capacity).</p>
                </div>
                <a href="{{ route('safety.dashboard') }}" class="text-xs font-semibold text-eco-700 hover:underline">Safety Center &rarr;</a>
            </div>

            <div class="space-y-4">
                @foreach($destinations as $dest)
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-semibold text-ink">{{ $dest->destination_name }}</span>
                            @include('components.capacity-badge', ['destination' => $dest])
                        </div>
                        <div class="h-2.5 w-full rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full {{ $dest->utilization_percent >= 90 ? 'bg-red-600' : ($dest->utilization_percent >= 70 ? 'bg-amber-500' : 'bg-eco-600') }}" style="width: {{ $dest->utilization_percent }}%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-muted">
                            <span>{{ $dest->location }}</span>
                            <span>{{ $dest->current_booked_count }} / {{ $dest->capacity }} cap</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Pending Vendor Approvals -->
        <div class="lg:col-span-5 surface-card p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-ink">Pending Vendor Accreditations</h2>
                        <p class="text-xs text-muted">Local MSMEs awaiting LGU verification.</p>
                    </div>
                    <a href="{{ route('lgu.vendors') }}" class="text-xs font-semibold text-eco-700 hover:underline">All Vendors &rarr;</a>
                </div>

                <div class="space-y-3">
                    @forelse($pendingVendors as $vendor)
                        <div class="rounded-xl border border-border bg-canvas p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-sm font-bold text-ink">{{ $vendor->business_name }}</p>
                                    <p class="text-xs text-muted">{{ $vendor->category }} &middot; {{ $vendor->destination ? $vendor->destination->destination_name : 'Unassigned' }}</p>
                                </div>
                                @include('components.status-pill', ['status' => $vendor->status])
                            </div>
                            <p class="text-xs text-muted">{{ $vendor->products_services }}</p>
                            <div class="flex gap-2 pt-1">
                                <form method="POST" action="{{ route('lgu.vendors.status', $vendor->vendor_id) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn-eco text-xs py-1.5 px-3">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('lgu.vendors.status', $vendor->vendor_id) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="suspended">
                                    <button type="submit" class="btn-danger text-xs py-1.5 px-3">Suspend</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-muted py-4">No pending vendor applications right now.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Reservations Table -->
    <div class="mt-6 surface-card overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-border">
            <h2 class="text-base font-bold text-ink">Recent Municipal Reservations (D3)</h2>
            <a href="{{ route('manager.reservations') }}" class="text-xs font-semibold text-eco-700 hover:underline">Manage All &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3 text-left">Ref</th>
                        <th class="px-5 py-3 text-left">Visitor</th>
                        <th class="px-5 py-3 text-left">Destination</th>
                        <th class="px-5 py-3 text-left">Window</th>
                        <th class="px-5 py-3 text-left">Pax</th>
                        <th class="px-5 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-surface">
                    @foreach($recentReservations as $res)
                        <tr>
                            <td class="px-5 py-3 font-mono text-xs font-semibold text-ink">{{ $res->booking_reference }}</td>
                            <td class="px-5 py-3 text-ink">{{ $res->user ? $res->user->full_name : 'Guest' }}</td>
                            <td class="px-5 py-3 text-muted">{{ $res->destination ? $res->destination->destination_name : '-' }}</td>
                            <td class="px-5 py-3 text-xs text-muted">{{ $res->timeSlot ? $res->timeSlot->slot_date->format('M d') . ' ' . substr($res->timeSlot->start_time, 0, 5) : '-' }}</td>
                            <td class="px-5 py-3 text-ink">{{ $res->visitor_count }}</td>
                            <td class="px-5 py-3">@include('components.status-pill', ['status' => $res->reservation_status])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

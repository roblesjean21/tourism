@extends('layouts.dashboard')

@section('title', 'Reservations Queue')
@section('page_title', 'Reservation Management (D3)')
@section('page_subtitle', 'Confirm, complete, or cancel visitor bookings. Cancelling automatically restores time-slot capacity.')

@section('content')
    <div class="surface-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3 text-left">Ref</th>
                        <th class="px-5 py-3 text-left">Tourist</th>
                        <th class="px-5 py-3 text-left">Destination &amp; Slot</th>
                        <th class="px-5 py-3 text-left">Pax / Total</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-left">Update Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-surface">
                    @foreach($reservations as $res)
                        <tr>
                            <td class="px-5 py-3.5 font-mono text-xs font-semibold text-ink">{{ $res->booking_reference }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-ink">{{ $res->user ? $res->user->full_name : 'Guest' }}</p>
                                <p class="text-xs text-muted">{{ $res->user ? $res->user->email : '' }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-ink">{{ $res->destination ? $res->destination->destination_name : '-' }}</p>
                                <p class="text-xs text-muted">
                                    {{ $res->timeSlot ? $res->timeSlot->slot_date->format('M d, Y') . ' (' . substr($res->timeSlot->start_time, 0, 5) . ')' : '' }}
                                </p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-ink">{{ $res->visitor_count }} pax</p>
                                <p class="text-xs text-muted">&#8369;{{ number_format($res->total_amount, 2) }}</p>
                            </td>
                            <td class="px-5 py-3.5">@include('components.status-pill', ['status' => $res->reservation_status])</td>
                            <td class="px-5 py-3.5">
                                <form method="POST" action="{{ route('manager.reservations.status', $res->reservation_id) }}" class="flex items-center gap-2">
                                    @csrf
                                    <label for="res-st-{{ $res->reservation_id }}" class="sr-only">Status for {{ $res->booking_reference }}</label>
                                    <select id="res-st-{{ $res->reservation_id }}" name="reservation_status" class="form-input py-1.5 text-xs w-32">
                                        @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $st)
                                            <option value="{{ $st }}" {{ $res->reservation_status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-secondary py-1.5 px-3 text-xs">Update</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

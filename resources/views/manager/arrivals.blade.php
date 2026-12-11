@extends('layouts.dashboard')

@section('title', 'Visitor Arrivals')
@section('page_title', 'Visitor Arrivals & Gate Check-In (D4)')
@section('page_subtitle', 'Log actual visitor headcounts at destination gates to monitor live eco-loop occupancy.')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Log Arrival Form -->
        <div class="lg:col-span-4 surface-card p-6 h-fit">
            <h2 class="text-base font-bold text-ink">Log Visitor Arrival</h2>
            <p class="text-xs text-muted mt-0.5">Match a reservation reference or log a walk-in gate check-in.</p>

            <form method="POST" action="{{ route('manager.arrivals.store') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="arr-res" class="form-label">Reservation Reference (Optional)</label>
                    <select id="arr-res" name="reservation_id" class="form-input">
                        <option value="">-- Walk-in / Manual Entry --</option>
                        @foreach($activeReservations as $ar)
                            <option value="{{ $ar->reservation_id }}">
                                {{ $ar->booking_reference }} - {{ $ar->user ? $ar->user->full_name : 'Visitor' }} ({{ $ar->visitor_count }} pax)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="arr-dest" class="form-label">Destination</label>
                    <select id="arr-dest" name="destination_id" required class="form-input">
                        @foreach($destinations as $d)
                            <option value="{{ $d->destination_id }}">{{ $d->destination_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="arr-pax" class="form-label">Actual Visitors</label>
                        <input id="arr-pax" name="actual_visitors" type="number" min="1" max="50" value="1" required class="form-input">
                    </div>
                    <div>
                        <label for="arr-status" class="form-label">Arrival Status</label>
                        <select id="arr-status" name="arrival_status" class="form-input">
                            <option value="checked_in">Checked In</option>
                            <option value="checked_out">Checked Out</option>
                            <option value="no_show">No Show</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn-primary w-full py-2.5">Record Arrival</button>
            </form>
        </div>

        <!-- Arrival Records Table -->
        <div class="lg:col-span-8 surface-card overflow-hidden">
            <div class="px-6 py-4 border-b border-border">
                <h2 class="text-base font-bold text-ink">Arrival Records Log</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-muted">
                        <tr>
                            <th class="px-5 py-3 text-left">Visitor</th>
                            <th class="px-5 py-3 text-left">Destination</th>
                            <th class="px-5 py-3 text-left">Actual Pax</th>
                            <th class="px-5 py-3 text-left">Time</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border bg-surface">
                        @foreach($arrivals as $arr)
                            <tr>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-ink">{{ $arr->user ? $arr->user->full_name : 'Visitor' }}</p>
                                    @if($arr->reservation)
                                        <p class="font-mono text-xs text-muted">{{ $arr->reservation->booking_reference }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-xs text-muted">{{ $arr->destination ? $arr->destination->destination_name : '-' }}</td>
                                <td class="px-5 py-3.5 font-semibold text-ink">{{ $arr->actual_visitors }}</td>
                                <td class="px-5 py-3.5 text-xs text-muted">{{ $arr->arrival_time->format('M d, H:i') }}</td>
                                <td class="px-5 py-3.5">@include('components.status-pill', ['status' => $arr->arrival_status])</td>
                                <td class="px-5 py-3.5">
                                    <form method="POST" action="{{ route('manager.arrivals.status', $arr->arrival_id) }}" class="flex items-center gap-2">
                                        @csrf
                                        <select name="arrival_status" aria-label="Update arrival status" class="form-input py-1 text-xs w-32">
                                            @foreach(['checked_in', 'checked_out', 'no_show'] as $ast)
                                                <option value="{{ $ast }}" {{ $arr->arrival_status === $ast ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $ast)) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-secondary py-1 px-2.5 text-xs">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

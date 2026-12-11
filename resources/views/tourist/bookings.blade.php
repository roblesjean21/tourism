@extends('layouts.dashboard')

@section('title', 'My Bookings')
@section('page_title', 'My Bookings & Eco-Passes')
@section('page_subtitle', 'Track your timed-entry reservations, view booking references, or cancel upcoming visits.')

@section('header_actions')
    <a href="{{ route('workspace.destinations.index') }}" class="btn-primary text-xs py-2 px-4">Book New Destination &rarr;</a>
@endsection

@section('content')
    @if($reservations->isEmpty())
        @include('components.empty-state', [
            'title' => 'No reservations yet',
            'message' => 'Explore our managed eco-tourism destinations and reserve your preferred timed-entry window.',
            'actionUrl' => route('workspace.destinations.index'),
            'actionLabel' => 'Explore Destinations',
        ])
    @else
        <div class="space-y-4">
            @foreach($reservations as $res)
                <article class="surface-card p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <img
                            src="{{ $res->destination ? $res->destination->primary_image : '/images/destinations/default.svg' }}"
                            alt="{{ $res->destination ? $res->destination->destination_name : 'Destination' }}"
                            class="h-20 w-24 rounded-xl object-cover border border-border shrink-0"
                        >
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-semibold text-eco-800 bg-eco-50 border border-eco-100 rounded-full px-2.5 py-0.5">
                                    {{ $res->booking_reference ?? 'RES-' . $res->reservation_id }}
                                </span>
                                @include('components.status-pill', ['status' => $res->reservation_status])
                                @if($res->arrivalRecord)
                                    @include('components.status-pill', ['status' => $res->arrivalRecord->arrival_status])
                                @endif
                            </div>
                            <h2 class="mt-1.5 text-base font-bold text-ink">
                                @if($res->destination)
                                    <a href="{{ route('workspace.destinations.show', $res->destination->destination_id) }}" class="hover:text-eco-700">
                                        {{ $res->destination->destination_name }}
                                    </a>
                                @else
                                    Destination Unavailable
                                @endif
                            </h2>
                            <p class="mt-0.5 text-xs text-muted">
                                @if($res->timeSlot)
                                    Visit Window: <strong class="text-ink">{{ $res->timeSlot->slot_date->format('M d, Y') }}</strong>
                                    ({{ substr($res->timeSlot->start_time, 0, 5) }} - {{ substr($res->timeSlot->end_time, 0, 5) }})
                                @endif
                                &middot; {{ $res->visitor_count }} visitor(s)
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between md:flex-col md:items-end gap-2 border-t md:border-t-0 pt-3 md:pt-0 border-border">
                        <div class="text-left md:text-right">
                            <p class="text-xs text-muted">Total Amount</p>
                            <p class="text-lg font-bold text-ink">&#8369;{{ number_format($res->total_amount, 2) }}</p>
                        </div>

                        @if(in_array($res->reservation_status, ['pending', 'confirmed'], true))
                            <form method="POST" action="{{ route('reservations.cancel', $res->reservation_id) }}">
                                @csrf
                                <button type="submit" class="btn-danger text-xs py-1.5 px-3" onclick="return confirm('Cancel this booking and release its time slots?')">
                                    Cancel Booking
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection

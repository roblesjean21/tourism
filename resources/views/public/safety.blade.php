@extends('layouts.app')

@section('title', 'Live Safety & Crowd Advisories — EcoLoop Tourism')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-10">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-eco-700">Emergency &amp; Eco-Loop Monitoring</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-ink">Live Crowd Capacity &amp; Safety Advisories</h1>
                <p class="mt-1 text-sm text-muted">Real-time destination occupancy and municipal safety bulletins issued by LGU &amp; Emergency Personnel.</p>
            </div>
            <a href="{{ route('destinations.index') }}" class="btn-primary text-xs py-2.5 px-5">Browse Available Sites</a>
        </div>

        <!-- Live Capacity Matrix -->
        <div class="surface-card p-6">
            <h2 class="text-lg font-bold text-ink mb-4">Real-Time Eco-Loop Occupancy</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($destinations as $dest)
                    <div class="rounded-xl border border-border bg-canvas p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-bold text-ink">{{ $dest->destination_name }}</h3>
                                <p class="text-xs text-muted">{{ $dest->location }}</p>
                            </div>
                            @include('components.capacity-badge', ['destination' => $dest])
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-200 overflow-hidden" role="progressbar" aria-valuenow="{{ $dest->utilization_percent }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $dest->destination_name }} occupancy">
                            <div class="h-full rounded-full {{ $dest->utilization_percent >= 90 ? 'bg-red-600' : ($dest->utilization_percent >= 70 ? 'bg-amber-500' : 'bg-eco-600') }}" style="width: {{ $dest->utilization_percent }}%"></div>
                        </div>
                        <div class="flex items-center justify-between text-xs text-muted">
                            <span>{{ $dest->current_booked_count }} / {{ $dest->capacity }} capacity</span>
                            <a href="{{ route('destinations.show', $dest->destination_id) }}" class="font-semibold text-ink hover:text-eco-700">View Slots &rarr;</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Active Bulletins -->
        <div class="space-y-4">
            <h2 class="text-xl font-bold text-ink">Active Safety Bulletins &amp; Policy Updates</h2>
            @forelse($alerts as $alert)
                <article class="surface-card p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            @include('components.status-pill', ['status' => $alert->severity])
                            <span class="text-xs font-semibold text-muted">{{ $alert->destination ? $alert->destination->destination_name : 'Municipal-Wide Policy' }}</span>
                        </div>
                        <span class="text-xs text-muted">Issued {{ $alert->created_at->diffForHumans() }}</span>
                    </div>
                    <h3 class="mt-3 text-lg font-bold text-ink">{{ $alert->title }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-muted">{{ $alert->message }}</p>
                    @if($alert->policy_update)
                        <div class="mt-4 rounded-xl border border-eco-100 bg-eco-50 px-4 py-3 text-xs font-medium text-eco-800">
                            <strong>LGU Policy Update:</strong> {{ $alert->policy_update }}
                        </div>
                    @endif
                </article>
            @empty
                @include('components.empty-state', [
                    'title' => 'All clear across municipal destinations',
                    'message' => 'There are currently no active weather, capacity, or emergency advisories.',
                ])
            @endforelse
        </div>
    </section>
@endsection

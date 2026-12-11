@extends('layouts.app')

@section('title', 'Destinations — EcoLoop Tourism')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-eco-700">Destination Directory</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-ink">Explore Managed Eco-Destinations</h1>
                <p class="mt-1 text-sm text-muted">Filter by visit date, category, or live availability to find your ideal timed entry window.</p>
            </div>
            <span class="text-sm font-medium text-muted">{{ $destinations->count() }} destination(s) found</span>
        </div>

        <form action="{{ route('destinations.index') }}" method="GET" class="surface-card p-5 mb-8">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                <div class="md:col-span-4">
                    <label for="filter-q" class="form-label">Search Keyword</label>
                    <input id="filter-q" name="q" type="text" value="{{ request('q') }}" placeholder="Name, location, or activity..." class="form-input">
                </div>
                <div class="md:col-span-2">
                    <label for="filter-category" class="form-label">Category</label>
                    <select id="filter-category" name="category" class="form-input">
                        <option value="">All</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="filter-date" class="form-label">Slot Date</label>
                    <input id="filter-date" name="date" type="date" value="{{ request('date') }}" min="{{ date('Y-m-d') }}" class="form-input">
                </div>
                <div class="md:col-span-2">
                    <label for="filter-availability" class="form-label">Status</label>
                    <select id="filter-availability" name="availability" class="form-input">
                        <option value="">Any Status</option>
                        <option value="available" {{ request('availability') === 'available' ? 'selected' : '' }}>Available Only</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="btn-primary flex-1 py-2.5">Filter</button>
                    @if(request()->hasAny(['q', 'category', 'date', 'availability']))
                        <a href="{{ route('destinations.index') }}" class="btn-secondary py-2.5 px-3" aria-label="Reset filters">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @if($destinations->isEmpty())
            @include('components.empty-state', [
                'title' => 'No matching destinations',
                'message' => 'Try clearing your date or keyword filter to view all open eco-loop sites.',
                'actionUrl' => route('destinations.index'),
                'actionLabel' => 'Show All Destinations',
            ])
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($destinations as $destination)
                    @include('components.destination-card', ['destination' => $destination])
                @endforeach
            </div>
        @endif
    </section>
@endsection

@extends('layouts.dashboard')

@section('title', 'Browse Destinations')
@section('page_title', 'Browse Eco-Destinations')
@section('page_subtitle', 'Check live capacity across municipal eco-sites and lock a timed-entry window.')

@section('header_actions')
    <a href="{{ route('tourist.bookings') }}" class="btn-secondary text-xs py-2 px-4">My Bookings</a>
@endsection

@section('content')
    <form action="{{ route('workspace.destinations.index') }}" method="GET" class="surface-card p-5 mb-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
            <div class="md:col-span-4">
                <label for="ws-q" class="form-label">Search Destination</label>
                <input id="ws-q" name="q" type="text" value="{{ request('q') }}" placeholder="Name, location, or activity..." class="form-input">
            </div>
            <div class="md:col-span-2">
                <label for="ws-category" class="form-label">Category</label>
                <select id="ws-category" name="category" class="form-input">
                    <option value="">All</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="ws-date" class="form-label">Slot Date</label>
                <input id="ws-date" name="date" type="date" value="{{ request('date') }}" min="{{ date('Y-m-d') }}" class="form-input">
            </div>
            <div class="md:col-span-2">
                <label for="ws-availability" class="form-label">Status</label>
                <select id="ws-availability" name="availability" class="form-input">
                    <option value="">Any Status</option>
                    <option value="available" {{ request('availability') === 'available' ? 'selected' : '' }}>Available Only</option>
                </select>
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="btn-primary flex-1 py-2.5 text-xs">Apply</button>
                @if(request()->hasAny(['q', 'category', 'date', 'availability']))
                    <a href="{{ route('workspace.destinations.index') }}" class="btn-secondary py-2.5 px-3 text-xs">Reset</a>
                @endif
            </div>
        </div>
    </form>

    @if($destinations->isEmpty())
        @include('components.empty-state', [
            'title' => 'No matching destinations',
            'message' => 'Try clearing your date or keyword filter to see all open eco-loop sites.',
            'actionUrl' => route('workspace.destinations.index'),
            'actionLabel' => 'Show All Destinations',
        ])
    @else
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($destinations as $destination)
                <article class="surface-card overflow-hidden flex flex-col">
                    <a href="{{ route('workspace.destinations.show', $destination->destination_id) }}" class="relative block aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ $destination->primary_image }}" alt="{{ $destination->destination_name }}" class="h-full w-full object-cover transition-transform duration-300 hover:scale-105" loading="lazy">
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                            @if($destination->category)
                                <span class="rounded-full bg-surface/95 px-2.5 py-0.5 text-xs font-semibold text-ink">{{ $destination->category }}</span>
                            @endif
                        </div>
                        <div class="absolute bottom-3 left-3">
                            @include('components.capacity-badge', ['destination' => $destination])
                        </div>
                    </a>

                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs text-muted">
                                <span>{{ $destination->location }}</span>
                                <span class="font-semibold text-ink">{{ number_format($destination->average_rating, 1) }} &#9733;</span>
                            </div>
                            <h2 class="mt-1 text-base font-bold text-ink">
                                <a href="{{ route('workspace.destinations.show', $destination->destination_id) }}" class="hover:text-eco-700">
                                    {{ $destination->destination_name }}
                                </a>
                            </h2>
                            <p class="mt-1.5 text-xs text-muted line-clamp-2">{{ \Illuminate\Support\Str::limit($destination->description, 100) }}</p>

                            <div class="mt-3 space-y-1">
                                <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $destination->utilization_percent >= 90 ? 'bg-red-600' : ($destination->utilization_percent >= 70 ? 'bg-amber-500' : 'bg-eco-600') }}" style="width: {{ $destination->utilization_percent }}%"></div>
                                </div>
                                <p class="text-[11px] text-muted">{{ $destination->current_booked_count }} / {{ $destination->capacity }} daily eco-cap</p>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-border flex items-center justify-between">
                            <div>
                                <span class="text-base font-bold text-ink">&#8369;{{ number_format($destination->price, 0) }}</span>
                                <span class="text-xs text-muted">/ visitor</span>
                            </div>
                            <a href="{{ route('workspace.destinations.show', $destination->destination_id) }}" class="btn-primary text-xs py-2 px-4">
                                Reserve Slot &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection

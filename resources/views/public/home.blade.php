@extends('layouts.app')

@section('title', 'EcoLoop Tourism — Timed-Entry Eco-Destinations & Local Stewardship')

@section('content')
    <!-- Editorial Hero Section (Wanderly + Magnolia inspired) -->
    <section class="relative overflow-hidden bg-surface border-b border-border">
        <div class="mx-auto max-w-7xl px-4 pt-10 pb-14 sm:px-6 lg:px-8 lg:pt-14 lg:pb-16">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-6 space-y-6">
                    <h1 class="text-4xl font-bold tracking-tight text-ink sm:text-5xl leading-[1.1]">
                        Explore Sustainably.
                        <span class="block font-serif italic font-normal text-eco-700 mt-1">Reserve Your Eco-Window.</span>
                    </h1>

                    <p class="max-w-xl text-base leading-relaxed text-muted">
                        Book timed entry slots across protected lagoons, mountain ridges, and heritage districts. Check real-time crowd capacity, discover LGU-accredited local vendors, and travel with live safety advisories.
                    </p>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('destinations.index') }}" class="btn-primary">
                            <span>Explore Destinations</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('safety.public') }}" class="btn-secondary">
                            View Live Crowd &amp; Safety
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-4 pt-4 border-t border-border max-w-lg">
                        <div>
                            <p class="text-2xl font-bold text-ink">{{ $destinations->count() }}</p>
                            <p class="text-xs text-muted">Managed Eco-Sites</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-ink">{{ $approvedVendors->count() }}+</p>
                            <p class="text-xs text-muted">Accredited Vendors</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-eco-700">Live</p>
                            <p class="text-xs text-muted">Slot &amp; Flow Control</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative rounded-3xl overflow-hidden border border-border bg-slate-100 aspect-[4/3]">
                        <img
                            src="/images/destinations/hero-main.jpg"
                            alt="Scenic mountain valley and coastal eco-tourism reserve"
                            class="h-full w-full object-cover"
                        >
                        @if($featuredHero->isNotEmpty())
                            @php $spotlight = $featuredHero->first(); @endphp
                            <div class="absolute bottom-4 left-4 right-4 sm:left-auto sm:right-4 sm:w-72 rounded-2xl border border-border bg-surface/95 p-4 backdrop-blur">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-eco-700">Live Window Spotlight</span>
                                    @include('components.capacity-badge', ['destination' => $spotlight])
                                </div>
                                <p class="mt-1.5 text-sm font-bold text-ink">{{ $spotlight->destination_name }}</p>
                                <p class="text-xs text-muted">{{ $spotlight->location }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Floating Search & Filter Bar (Magnolia / Wanderly pattern) -->
            <form action="{{ route('destinations.index') }}" method="GET" class="mt-10 rounded-2xl border border-border bg-surface p-4 sm:p-5">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                    <div class="md:col-span-4">
                        <label for="home-q" class="form-label">Destination or Location</label>
                        <input id="home-q" name="q" type="text" placeholder="e.g. Palawan, Sagada, Lagoon..." class="form-input">
                    </div>
                    <div class="md:col-span-3">
                        <label for="home-date" class="form-label">Visit Date</label>
                        <input id="home-date" name="date" type="date" min="{{ date('Y-m-d') }}" class="form-input">
                    </div>
                    <div class="md:col-span-3">
                        <label for="home-category" class="form-label">Category</label>
                        <select id="home-category" name="category" class="form-input">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="btn-primary w-full py-2.5">
                            <span>Search Now</span>
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </div>

                @if($categories->isNotEmpty())
                    <div class="mt-4 flex flex-wrap items-center gap-2 pt-3 border-t border-border">
                        <span class="text-xs font-semibold text-muted mr-1">Quick Filters:</span>
                        <a href="{{ route('destinations.index', ['availability' => 'available']) }}" class="rounded-full border border-border bg-slate-50 px-3 py-1 text-xs font-medium text-ink hover:bg-slate-100">Available Now</a>
                        @foreach($categories as $cat)
                            <a href="{{ route('destinations.index', ['category' => $cat]) }}" class="rounded-full border border-border bg-surface px-3 py-1 text-xs font-medium text-muted hover:text-ink hover:bg-slate-50">{{ $cat }}</a>
                        @endforeach
                    </div>
                @endif
            </form>
        </div>
    </section>

    <!-- Magnolia-Style Featured Bento Grid -->
    @if($featuredHero->count() >= 3)
        <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-7">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-eco-700">Curated Eco-Routes</p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-ink sm:text-3xl">Featured Destinations</h2>
                </div>
                <a href="{{ route('destinations.index') }}" class="text-sm font-semibold text-ink hover:text-eco-700">
                    View all destinations &rarr;
                </a>
            </div>

            @php
                $primary = $featuredHero->values()->get(0);
                $secOne = $featuredHero->values()->get(1);
                $secTwo = $featuredHero->values()->get(2);
            @endphp

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
                <!-- Left Large Feature Card -->
                <article class="relative lg:col-span-7 rounded-2xl overflow-hidden border border-border min-h-[340px] lg:min-h-[430px] flex items-end bg-slate-900">
                    <img src="{{ $primary->primary_image }}" alt="{{ $primary->destination_name }}" class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-transparent"></div>
                    <div class="relative z-10 p-6 sm:p-8 text-white w-full">
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-ink">Featured</span>
                            @include('components.capacity-badge', ['destination' => $primary])
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $primary->destination_name }}</h3>
                        <p class="mt-2 text-sm text-slate-200 max-w-xl">{{ \Illuminate\Support\Str::limit($primary->description, 130) }}</p>
                        <div class="mt-4 flex items-center justify-between gap-4">
                            <span class="text-sm font-semibold text-slate-100">{{ $primary->location }} &middot; &#8369;{{ number_format($primary->price, 0) }}</span>
                            <a href="{{ route('destinations.show', $primary->destination_id) }}" class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-xs font-bold text-ink hover:bg-slate-100">
                                Reserve Slot &rarr;
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Right Stacked Cards -->
                <div class="lg:col-span-5 flex flex-col gap-5">
                    @foreach([$secOne, $secTwo] as $item)
                        <article class="relative flex-1 rounded-2xl overflow-hidden border border-border min-h-[205px] flex items-end bg-slate-900">
                            <img src="{{ $item->primary_image }}" alt="{{ $item->destination_name }}" class="absolute inset-0 h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/25 to-transparent"></div>
                            <div class="relative z-10 p-5 text-white w-full">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="rounded-full bg-white/95 px-2.5 py-0.5 text-xs font-semibold text-ink">{{ $item->category }}</span>
                                    @include('components.capacity-badge', ['destination' => $item])
                                </div>
                                <h3 class="text-lg font-bold">{{ $item->destination_name }}</h3>
                                <div class="mt-2 flex items-center justify-between">
                                    <span class="text-xs text-slate-200">{{ $item->location }}</span>
                                    <a href="{{ route('destinations.show', $item->destination_id) }}" class="rounded-full bg-white px-3.5 py-1.5 text-xs font-bold text-ink hover:bg-slate-100">
                                        Book Now &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Handpicked Places Grid (Wanderly pattern) -->
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-7">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-eco-700">Real-Time Availability</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-ink sm:text-3xl">Handpicked Places Worth Exploring</h2>
            </div>
            <p class="text-sm text-muted">Timed-entry slots prevent overcrowding and protect local ecosystems.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($destinations as $destination)
                @include('components.destination-card', ['destination' => $destination])
            @endforeach
        </div>
    </section>

    <!-- Active Safety & Eco-Loop Advisories -->
    @if($activeAlerts->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
            <div class="surface-card p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-eco-700">Emergency &amp; LGU Advisories</p>
                        <h2 class="mt-1 text-xl font-bold text-ink sm:text-2xl">Live Safety &amp; Eco-Policy Updates</h2>
                    </div>
                    <a href="{{ route('safety.public') }}" class="btn-secondary text-xs py-2 px-4">All Safety Bulletins</a>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    @foreach($activeAlerts as $alert)
                        <div class="rounded-xl border border-border bg-canvas p-4 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    @include('components.status-pill', ['status' => $alert->severity])
                                    <span class="text-xs text-muted">{{ $alert->destination ? $alert->destination->destination_name : 'All Municipal Sites' }}</span>
                                </div>
                                <h3 class="mt-2.5 text-sm font-bold text-ink">{{ $alert->title }}</h3>
                                <p class="mt-1 text-xs leading-relaxed text-muted">{{ $alert->message }}</p>
                            </div>
                            @if($alert->policy_update)
                                <p class="mt-3 pt-2.5 border-t border-border text-xs font-medium text-eco-800">
                                    Policy: {{ $alert->policy_update }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Accredited Local Vendors & Visitor Reviews -->
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <!-- Local Vendors -->
            <div class="lg:col-span-7 surface-card p-6 sm:p-8">
                <p class="text-xs font-semibold uppercase tracking-wider text-eco-700">Community MSME Integration</p>
                <h2 class="mt-1 text-xl font-bold text-ink sm:text-2xl">LGU-Accredited Local Vendors</h2>
                <p class="mt-1 text-sm text-muted">Support vetted community guides, eco-gear outfitters, and heritage artisans stationed at each destination.</p>

                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @forelse($approvedVendors as $vendor)
                        <div class="rounded-xl border border-border bg-canvas p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-eco-700">{{ $vendor->category }}</span>
                                @include('components.status-pill', ['status' => $vendor->status])
                            </div>
                            <h3 class="mt-1.5 text-sm font-bold text-ink">{{ $vendor->business_name }}</h3>
                            <p class="mt-1 text-xs text-muted">{{ \Illuminate\Support\Str::limit($vendor->products_services, 90) }}</p>
                            @if($vendor->destination)
                                <p class="mt-2 text-xs font-medium text-ink">Site: {{ $vendor->destination->destination_name }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-muted">No accredited vendors listed yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Traveler Testimonials -->
            <div class="lg:col-span-5 surface-card p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-eco-700">Visitor Feedback</p>
                    <h2 class="mt-1 text-xl font-bold text-ink sm:text-2xl">What Our Travelers Say</h2>

                    <div class="mt-5 space-y-4">
                        @forelse($feedbacks as $fb)
                            <blockquote class="rounded-xl border border-border bg-canvas p-4">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-ink">{{ $fb->user ? $fb->user->full_name : 'Verified Visitor' }}</span>
                                    <span class="font-semibold text-amber-600">{{ $fb->rating }}/5 &#9733;</span>
                                </div>
                                <p class="mt-2 text-xs leading-relaxed text-muted">"{{ $fb->comment }}"</p>
                                @if($fb->destination)
                                    <p class="mt-2 text-xs font-medium text-eco-700">{{ $fb->destination->destination_name }}</p>
                                @endif
                            </blockquote>
                        @empty
                            <p class="text-sm text-muted">Reviews from verified visitors will appear here.</p>
                        @endforelse
                    </div>
                </div>

                <div class="mt-6 rounded-xl bg-eco-50 border border-eco-100 p-4 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-ink">Ready for your next eco-window?</p>
                        <p class="text-xs text-muted">Book in under 60 seconds with instant slot lock.</p>
                    </div>
                    <a href="{{ route('destinations.index') }}" class="btn-primary text-xs py-2 px-4 shrink-0">Explore</a>
                </div>
            </div>
        </div>
    </section>
@endsection

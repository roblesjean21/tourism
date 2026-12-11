@extends('layouts.app')

@section('title', $destination->destination_name . ' — EcoLoop Tourism')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-5 text-xs font-medium text-muted flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-ink">Home</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('destinations.index') }}" class="hover:text-ink">Destinations</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink font-semibold">{{ $destination->destination_name }}</span>
        </nav>

        <!-- Header & Gallery -->
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($destination->category)
                            <span class="rounded-full border border-border bg-surface px-3 py-1 text-xs font-semibold text-ink">{{ $destination->category }}</span>
                        @endif
                        @include('components.capacity-badge', ['destination' => $destination])
                        @include('components.status-pill', ['status' => $destination->status])
                    </div>
                    <h1 class="text-3xl font-bold tracking-tight text-ink sm:text-4xl">{{ $destination->destination_name }}</h1>
                    <p class="text-sm text-muted">
                        {{ $destination->location }} &middot; Daily Eco-Cap: <strong class="text-ink">{{ $destination->capacity }} visitors</strong> &middot; Rating: <strong class="text-ink">{{ number_format($destination->average_rating, 1) }}/5</strong>
                    </p>
                </div>

                <!-- Image Gallery -->
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @forelse($destination->images as $idx => $img)
                        <div class="overflow-hidden rounded-2xl border border-border bg-slate-100 {{ $idx === 0 && $destination->images->count() > 1 ? 'sm:col-span-2 aspect-[16/9]' : ($destination->images->count() === 1 ? 'sm:col-span-2 aspect-[16/9]' : 'aspect-[4/3]') }}">
                            <img src="{{ $img->image_path }}" alt="{{ $destination->destination_name }} view {{ $idx + 1 }}" class="h-full w-full object-cover">
                        </div>
                    @empty
                        <div class="sm:col-span-2 overflow-hidden rounded-2xl border border-border bg-slate-100 aspect-[16/9]">
                            <img src="/images/destinations/default.svg" alt="{{ $destination->destination_name }}" class="h-full w-full object-cover">
                        </div>
                    @endforelse
                </div>

                <!-- About & Facilities -->
                <div class="surface-card p-6 space-y-5">
                    <div>
                        <h2 class="text-lg font-bold text-ink">About This Destination</h2>
                        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $destination->description }}</p>
                    </div>

                    <div class="pt-4 border-t border-border">
                        <h3 class="text-sm font-bold text-ink">Available On-Site Facilities</h3>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @forelse($destination->facilities as $facility)
                                <span class="inline-flex items-center rounded-full border border-border bg-canvas px-3 py-1 text-xs font-medium text-ink">
                                    {{ $facility->facility_name }}
                                </span>
                            @empty
                                <span class="text-xs text-muted">Standard eco-park amenities available.</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Active Safety Advisories for this Site -->
                @if($destination->safetyAlerts->isNotEmpty())
                    <div class="surface-card p-6 border-amber-200 bg-amber-50/40">
                        <h2 class="text-base font-bold text-ink">Active Safety &amp; Policy Notices</h2>
                        <div class="mt-3 space-y-3">
                            @foreach($destination->safetyAlerts as $alert)
                                <div class="rounded-xl border border-amber-200 bg-surface p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <h3 class="text-sm font-bold text-ink">{{ $alert->title }}</h3>
                                        @include('components.status-pill', ['status' => $alert->severity])
                                    </div>
                                    <p class="mt-1 text-xs text-muted">{{ $alert->message }}</p>
                                    @if($alert->policy_update)
                                        <p class="mt-2 text-xs font-semibold text-eco-800">Policy: {{ $alert->policy_update }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Accredited Local Vendors at this Site -->
                <div class="surface-card p-6">
                    <h2 class="text-lg font-bold text-ink">Accredited Local Vendors at This Site</h2>
                    <p class="text-xs text-muted mt-0.5">Official community MSMEs vetted by the LGU Tourism Office.</p>
                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @forelse($destination->vendors as $vendor)
                            <div class="rounded-xl border border-border bg-canvas p-4">
                                <span class="text-xs font-semibold text-eco-700">{{ $vendor->category }}</span>
                                <h3 class="mt-1 text-sm font-bold text-ink">{{ $vendor->business_name }}</h3>
                                <p class="mt-1 text-xs text-muted">{{ $vendor->products_services }}</p>
                                <p class="mt-2 text-xs font-medium text-ink">Contact: {{ $vendor->contact_number }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-muted sm:col-span-2">No accredited vendors assigned to this destination yet.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Visitor Reviews & Feedback Form -->
                <div class="surface-card p-6 space-y-5">
                    <h2 class="text-lg font-bold text-ink">Visitor Reviews ({{ $destination->feedbacks->count() }})</h2>
                    <div class="space-y-3">
                        @forelse($destination->feedbacks as $fb)
                            <div class="rounded-xl border border-border bg-canvas p-4">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-ink">{{ $fb->user ? $fb->user->full_name : 'Verified Visitor' }}</span>
                                    <span class="font-semibold text-amber-600">{{ $fb->rating }}/5 &#9733;</span>
                                </div>
                                <p class="mt-1.5 text-sm text-muted">{{ $fb->comment }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-muted">Be the first visitor to share feedback for this destination.</p>
                        @endforelse
                    </div>

                    @auth
                        <form method="POST" action="{{ route('feedback.store') }}" class="pt-4 border-t border-border space-y-3">
                            @csrf
                            <input type="hidden" name="destination_id" value="{{ $destination->destination_id }}">
                            <h3 class="text-sm font-bold text-ink">Leave Visitor Feedback</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label for="fb-rating" class="form-label">Rating</label>
                                    <select id="fb-rating" name="rating" class="form-input">
                                        <option value="5">5 - Outstanding</option>
                                        <option value="4">4 - Very Good</option>
                                        <option value="3">3 - Good</option>
                                        <option value="2">2 - Fair</option>
                                        <option value="1">1 - Needs Improvement</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="fb-comment" class="form-label">Your Experience</label>
                                    <input id="fb-comment" name="comment" type="text" required placeholder="Share how the timed entry and site facilities were..." class="form-input">
                                </div>
                            </div>
                            <button type="submit" class="btn-secondary text-xs py-2 px-4">Submit Review</button>
                        </form>
                    @endauth
                </div>
            </div>

            <!-- Right Sticky Booking Panel (Follows Flowchart strictly) -->
            <div class="lg:col-span-5">
                <div class="surface-card p-6 sticky top-24 space-y-5">
                    <div class="flex items-baseline justify-between border-b border-border pb-4">
                        <div>
                            <span class="text-2xl font-bold text-ink">&#8369;{{ number_format($destination->price, 2) }}</span>
                            <span class="text-xs text-muted">/ visitor</span>
                        </div>
                        @include('components.capacity-badge', ['destination' => $destination])
                    </div>

                    @if($destination->status !== 'available')
                        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                            <p class="font-semibold">Destination Currently {{ ucfirst($destination->status) }}</p>
                            <p class="mt-1 text-xs">Per the reservation flow, new bookings are paused until the site returns to Available status.</p>
                        </div>
                    @elseif($timeSlots->isEmpty())
                        <div role="status" class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                            <p class="font-semibold">No Upcoming Time Slots Open</p>
                            <p class="mt-1 text-xs">Destination managers have not published upcoming windows yet. Check back soon.</p>
                        </div>
                    @else
                        @auth
                            <form method="POST" action="{{ route('reservations.store') }}" class="space-y-4">
                                @csrf
                                <input type="hidden" name="destination_id" value="{{ $destination->destination_id }}">

                                <div>
                                    <label for="slot_id" class="form-label">Select Available Time Window</label>
                                    <select id="slot_id" name="slot_id" required class="form-input">
                                        @foreach($timeSlots as $slot)
                                            <option value="{{ $slot->slot_id }}" {{ $slot->available_slots <= 0 ? 'disabled' : '' }}>
                                                {{ $slot->slot_date->format('M d, Y') }} ({{ substr($slot->start_time, 0, 5) }} - {{ substr($slot->end_time, 0, 5) }}) — {{ $slot->available_slots }}/{{ $slot->capacity }} left
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="visitor_count" class="form-label">Number of Visitors</label>
                                    <input id="visitor_count" name="visitor_count" type="number" min="1" max="20" value="1" required class="form-input">
                                    <p class="mt-1 text-xs text-muted">Eco-loop cap checks availability atomically upon confirmation.</p>
                                </div>

                                <div class="rounded-xl bg-canvas border border-border p-3.5 text-xs space-y-1.5">
                                    <div class="flex justify-between">
                                        <span class="text-muted">Rate per visitor</span>
                                        <span class="font-semibold text-ink">&#8369;{{ number_format($destination->price, 2) }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-muted">Estimated total</span>
                                        <span id="est-total" class="font-bold text-ink">&#8369;{{ number_format($destination->price, 2) }}</span>
                                    </div>
                                </div>

                                <button type="submit" class="btn-primary w-full py-3">
                                    Confirm Reservation &rarr;
                                </button>
                            </form>

                            <script>
                                (function () {
                                    var input = document.getElementById('visitor_count');
                                    var out = document.getElementById('est-total');
                                    var price = {{ (float) $destination->price }};
                                    if (input && out) {
                                        input.addEventListener('input', function () {
                                            var count = Math.max(1, parseInt(input.value || '1', 10));
                                            out.textContent = '\u20B1' + (count * price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                                        });
                                    }
                                })();
                            </script>
                        @else
                            <div class="rounded-xl border border-border bg-canvas p-5 space-y-3">
                                <p class="text-sm font-bold text-ink">Sign in to Make a Reservation</p>
                                <p class="text-xs text-muted">Per the visitor booking workflow, an active account is required before locking a timed-entry slot.</p>
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <a href="{{ route('login') }}" class="btn-primary flex-1 text-xs py-2.5">Log In</a>
                                    <a href="{{ route('register') }}" class="btn-secondary flex-1 text-xs py-2.5">Create Account</a>
                                </div>
                                <a href="{{ route('demo.login', 'tourist') }}" class="block text-center text-xs font-semibold text-eco-700 hover:underline pt-1">
                                    Or try 1-click Tourist Demo Login &rarr;
                                </a>
                            </div>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@extends('layouts.dashboard')

@section('title', 'Destinations & Time Slots')
@section('page_title', 'Destinations & Timed-Entry Slots (D2)')
@section('page_subtitle', 'Create or edit destinations, attach facilities, and publish timed-entry capacity slots.')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Create Destination Form -->
        <div class="lg:col-span-4 space-y-6">
            <div class="surface-card p-6">
                <h2 class="text-base font-bold text-ink">Add New Destination</h2>
                <form method="POST" action="{{ route('manager.destinations.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                    @csrf
                    <div>
                        <label for="new-dest-name" class="form-label">Destination Name</label>
                        <input id="new-dest-name" name="destination_name" type="text" required class="form-input">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="new-dest-cat" class="form-label">Category</label>
                            <select id="new-dest-cat" name="category" class="form-input">
                                <option value="Eco-Park">Eco-Park</option>
                                <option value="Island">Island</option>
                                <option value="Highland">Highland</option>
                                <option value="Heritage">Heritage</option>
                            </select>
                        </div>
                        <div>
                            <label for="new-dest-status" class="form-label">Status</label>
                            <select id="new-dest-status" name="status" class="form-input">
                                <option value="available">Available</option>
                                <option value="full">Full</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="new-dest-loc" class="form-label">Location</label>
                        <input id="new-dest-loc" name="location" type="text" required class="form-input">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="new-dest-price" class="form-label">Fee (&#8369;)</label>
                            <input id="new-dest-price" name="price" type="number" step="0.01" min="0" value="250" required class="form-input">
                        </div>
                        <div>
                            <label for="new-dest-cap" class="form-label">Daily Capacity</label>
                            <input id="new-dest-cap" name="capacity" type="number" min="1" value="100" required class="form-input">
                        </div>
                    </div>
                    <div>
                        <label for="new-dest-desc" class="form-label">Description</label>
                        <textarea id="new-dest-desc" name="description" rows="3" required class="form-input"></textarea>
                    </div>
                    <div>
                        <span class="form-label">Facilities</span>
                        <div class="grid grid-cols-2 gap-1.5 text-xs">
                            @foreach($facilities as $fac)
                                <label class="inline-flex items-center gap-1.5 text-muted">
                                    <input type="checkbox" name="facilities[]" value="{{ $fac->facility_id }}" class="rounded border-border text-eco-700">
                                    <span>{{ $fac->facility_name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label for="new-dest-img" class="form-label">Photo Upload (Optional)</label>
                        <input id="new-dest-img" name="image_file" type="file" accept="image/*" class="form-input py-2 text-xs">
                    </div>
                    <button type="submit" class="btn-primary w-full py-2.5">Create Destination</button>
                </form>
            </div>

            <!-- Add Time Slot Form -->
            <div class="surface-card p-6">
                <h2 class="text-base font-bold text-ink">Publish Time Slot</h2>
                <form method="POST" action="{{ route('manager.slots.store') }}" class="mt-4 space-y-3.5">
                    @csrf
                    <div>
                        <label for="slot-dest" class="form-label">Destination</label>
                        <select id="slot-dest" name="destination_id" required class="form-input">
                            @foreach($destinations as $d)
                                <option value="{{ $d->destination_id }}">{{ $d->destination_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="slot-date" class="form-label">Date</label>
                        <input id="slot-date" name="slot_date" type="date" value="{{ now()->addDay()->toDateString() }}" required class="form-input">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="slot-start" class="form-label">Start Time</label>
                            <input id="slot-start" name="start_time" type="time" value="08:00" required class="form-input">
                        </div>
                        <div>
                            <label for="slot-end" class="form-label">End Time</label>
                            <input id="slot-end" name="end_time" type="time" value="12:00" required class="form-input">
                        </div>
                    </div>
                    <div>
                        <label for="slot-cap" class="form-label">Slot Capacity</label>
                        <input id="slot-cap" name="capacity" type="number" min="1" value="50" required class="form-input">
                    </div>
                    <button type="submit" class="btn-eco w-full py-2.5">Add Time Slot</button>
                </form>
            </div>
        </div>

        <!-- Existing Destinations List + Inline Edit & Slots -->
        <div class="lg:col-span-8 space-y-5">
            @foreach($destinations as $dest)
                <article class="surface-card p-6 space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-center gap-3.5">
                            <img src="{{ $dest->primary_image }}" alt="{{ $dest->destination_name }}" class="h-16 w-20 rounded-xl object-cover border border-border">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-lg font-bold text-ink">{{ $dest->destination_name }}</h3>
                                    @include('components.status-pill', ['status' => $dest->status])
                                    @include('components.capacity-badge', ['destination' => $dest])
                                </div>
                                <p class="text-xs text-muted">{{ $dest->location }} &middot; {{ $dest->category }} &middot; &#8369;{{ number_format($dest->price, 2) }} &middot; Cap: {{ $dest->capacity }}</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('manager.destinations.delete', $dest->destination_id) }}">
                            @csrf
                            <button type="submit" class="btn-danger text-xs py-1.5 px-3" onclick="return confirm('Delete {{ $dest->destination_name }}?')">Delete</button>
                        </form>
                    </div>

                    <!-- Quick Update Details -->
                    <details class="rounded-xl border border-border bg-canvas p-4">
                        <summary class="cursor-pointer text-xs font-semibold text-ink">Edit Destination Details &amp; Facilities</summary>
                        <form method="POST" action="{{ route('manager.destinations.update', $dest->destination_id) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="form-label">Name</label>
                                    <input name="destination_name" type="text" value="{{ $dest->destination_name }}" required class="form-input">
                                </div>
                                <div>
                                    <label class="form-label">Location</label>
                                    <input name="location" type="text" value="{{ $dest->location }}" required class="form-input">
                                </div>
                                <div>
                                    <label class="form-label">Category</label>
                                    <input name="category" type="text" value="{{ $dest->category }}" required class="form-input">
                                </div>
                                <div>
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-input">
                                        @foreach(['available', 'full', 'maintenance', 'closed'] as $st)
                                            <option value="{{ $st }}" {{ $dest->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">Price (&#8369;)</label>
                                    <input name="price" type="number" step="0.01" value="{{ $dest->price }}" required class="form-input">
                                </div>
                                <div>
                                    <label class="form-label">Daily Capacity</label>
                                    <input name="capacity" type="number" value="{{ $dest->capacity }}" required class="form-input">
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="2" required class="form-input">{{ $dest->description }}</textarea>
                            </div>
                            <div>
                                <span class="form-label">Facilities</span>
                                <div class="flex flex-wrap gap-3 text-xs">
                                    @php $attached = $dest->facilities->pluck('facility_id')->toArray(); @endphp
                                    @foreach($facilities as $fac)
                                        <label class="inline-flex items-center gap-1.5 text-muted">
                                            <input type="checkbox" name="facilities[]" value="{{ $fac->facility_id }}" {{ in_array($fac->facility_id, $attached) ? 'checked' : '' }} class="rounded border-border text-eco-700">
                                            <span>{{ $fac->facility_name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            <button type="submit" class="btn-primary text-xs py-2 px-4">Save Changes</button>
                        </form>
                    </details>

                    <!-- Active Slots Strip -->
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-muted mb-2">Upcoming Time Slots ({{ $dest->timeSlots->count() }})</p>
                        <div class="flex flex-wrap gap-2">
                            @forelse($dest->timeSlots->take(6) as $slot)
                                <div class="inline-flex items-center gap-2 rounded-xl border border-border bg-canvas px-3 py-1.5 text-xs">
                                    <span class="font-semibold text-ink">{{ $slot->slot_date->format('M d') }}</span>
                                    <span class="text-muted">{{ substr($slot->start_time, 0, 5) }}-{{ substr($slot->end_time, 0, 5) }}</span>
                                    <span class="font-bold text-eco-700">{{ $slot->available_slots }}/{{ $slot->capacity }}</span>
                                    <form method="POST" action="{{ route('manager.slots.delete', $slot->slot_id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-bold" aria-label="Delete slot">&times;</button>
                                    </form>
                                </div>
                            @empty
                                <span class="text-xs text-muted">No upcoming slots scheduled.</span>
                            @endforelse
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Local Vendor Hub')
@section('page_title', 'Local Vendor Storefront & Accreditation (D5)')
@section('page_subtitle', 'Maintain your LGU-verified business profile, services, and view upcoming visitor demand at your assigned site.')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Vendor Profile Form -->
        <div class="lg:col-span-6 surface-card p-6">
            <div class="flex items-center justify-between gap-2 pb-4 border-b border-border">
                <div>
                    <h2 class="text-base font-bold text-ink">Vendor Profile &amp; Products/Services</h2>
                    <p class="text-xs text-muted">Displayed publicly on your linked destination page once approved by the LGU.</p>
                </div>
                @if($vendor)
                    @include('components.status-pill', ['status' => $vendor->status])
                @endif
            </div>

            <form method="POST" action="{{ route('vendor.profile.save') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="business_name" class="form-label">Business Name</label>
                    <input id="business_name" name="business_name" type="text" value="{{ old('business_name', optional($vendor)->business_name) }}" required class="form-input">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="v-cat" class="form-label">Category</label>
                        <select id="v-cat" name="category" class="form-input">
                            @foreach(['Eco-Gear & Rentals', 'Local Food & Coffee', 'Handicrafts & Souvenirs', 'Guided Eco-Tours'] as $cat)
                                <option value="{{ $cat }}" {{ old('category', optional($vendor)->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="v-contact" class="form-label">Contact Number</label>
                        <input id="v-contact" name="contact_number" type="text" value="{{ old('contact_number', optional($vendor)->contact_number) }}" required class="form-input">
                    </div>
                </div>

                <div>
                    <label for="v-dest" class="form-label">Linked Eco-Destination</label>
                    <select id="v-dest" name="destination_id" class="form-input">
                        <option value="">-- Select Assigned Destination --</option>
                        @foreach($destinations as $d)
                            <option value="{{ $d->destination_id }}" {{ old('destination_id', optional($vendor)->destination_id) == $d->destination_id ? 'selected' : '' }}>
                                {{ $d->destination_name }} ({{ $d->location }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="v-offerings" class="form-label">Products &amp; Services Offered</label>
                    <textarea id="v-offerings" name="products_services" rows="4" required class="form-input">{{ old('products_services', optional($vendor)->products_services) }}</textarea>
                </div>

                <button type="submit" class="btn-primary w-full py-2.5">
                    {{ $vendor ? 'Update Storefront Details' : 'Submit for LGU Accreditation' }}
                </button>
            </form>
        </div>

        <!-- Demand Forecast -->
        <div class="lg:col-span-6 space-y-5">
            <div class="grid grid-cols-2 gap-4">
                @include('components.kpi-card', [
                    'label' => 'Accreditation Status',
                    'value' => $vendor ? ucfirst($vendor->status) : 'Not Registered',
                    'hint' => 'LGU D5 Verification',
                ])
                @include('components.kpi-card', [
                    'label' => 'Expected Site Visitors',
                    'value' => $expectedVisitors,
                    'hint' => $vendor && $vendor->destination ? $vendor->destination->destination_name : 'Link a site to see demand',
                ])
            </div>

            <div class="surface-card overflow-hidden">
                <div class="px-6 py-4 border-b border-border">
                    <h2 class="text-base font-bold text-ink">Upcoming Visitor Flow at Your Site</h2>
                    <p class="text-xs text-muted">Plan inventory and staffing using confirmed reservation windows.</p>
                </div>
                <div class="divide-y divide-border">
                    @forelse($forecastReservations as $res)
                        <div class="px-6 py-3.5 flex items-center justify-between text-sm">
                            <div>
                                <p class="font-semibold text-ink">{{ $res->visitor_count }} visitor(s) &middot; {{ $res->booking_reference }}</p>
                                <p class="text-xs text-muted">
                                    {{ $res->timeSlot ? $res->timeSlot->slot_date->format('M d, Y') . ' (' . substr($res->timeSlot->start_time, 0, 5) . ')' : '' }}
                                </p>
                            </div>
                            @include('components.status-pill', ['status' => $res->reservation_status])
                        </div>
                    @empty
                        <p class="p-6 text-sm text-muted">No upcoming bookings linked to your selected destination yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

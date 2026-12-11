@extends('layouts.dashboard')

@section('title', 'Vendor Accreditation')
@section('page_title', 'Local Vendor Accreditation (D5)')
@section('page_subtitle', 'Approve, review, or suspend local vendors integrated with municipal destinations.')

@section('content')
    <div class="surface-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3 text-left">Business</th>
                        <th class="px-5 py-3 text-left">Category</th>
                        <th class="px-5 py-3 text-left">Destination</th>
                        <th class="px-5 py-3 text-left">Offerings</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-left">Decision</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-surface">
                    @foreach($vendors as $vendor)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-ink">{{ $vendor->business_name }}</p>
                                <p class="text-xs text-muted">{{ $vendor->user ? $vendor->user->full_name : '' }} &middot; {{ $vendor->contact_number }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-medium text-ink">{{ $vendor->category }}</td>
                            <td class="px-5 py-3.5 text-xs text-muted">{{ $vendor->destination ? $vendor->destination->destination_name : 'Unassigned' }}</td>
                            <td class="px-5 py-3.5 text-xs text-muted max-w-xs">{{ \Illuminate\Support\Str::limit($vendor->products_services, 95) }}</td>
                            <td class="px-5 py-3.5">@include('components.status-pill', ['status' => $vendor->status])</td>
                            <td class="px-5 py-3.5">
                                <form method="POST" action="{{ route('lgu.vendors.status', $vendor->vendor_id) }}" class="flex items-center gap-2">
                                    @csrf
                                    <label for="vstatus-{{ $vendor->vendor_id }}" class="sr-only">Status for {{ $vendor->business_name }}</label>
                                    <select id="vstatus-{{ $vendor->vendor_id }}" name="status" class="form-input py-1.5 text-xs w-32">
                                        <option value="pending" {{ $vendor->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ $vendor->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="suspended" {{ $vendor->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                    <button type="submit" class="btn-secondary py-1.5 px-3 text-xs">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

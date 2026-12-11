@extends('layouts.dashboard')

@section('title', 'My Profile')
@section('page_title', 'Tourist Profile (Tourist_Profiles)')
@section('page_subtitle', 'Keep your contact details and emergency information up to date for faster site check-in.')

@section('content')
    <div class="max-w-2xl surface-card p-6 sm:p-8">
        <form method="POST" action="{{ route('tourist.profile.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="flex items-center gap-4 pb-5 border-b border-border">
                @if($profile->profile_picture)
                    <img src="{{ $profile->profile_picture }}" alt="{{ $user->full_name }}" class="h-16 w-16 rounded-full object-cover border border-border">
                @else
                    <div class="h-16 w-16 rounded-full bg-ink text-white flex items-center justify-center text-lg font-bold">
                        {{ strtoupper(substr($user->full_name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <p class="text-base font-bold text-ink">{{ $user->full_name }}</p>
                    <p class="text-xs text-muted">{{ $user->email }} &middot; {{ $user->role_label }}</p>
                </div>
            </div>

            <div>
                <label for="full_name" class="form-label">Full Name</label>
                <input id="full_name" name="full_name" type="text" value="{{ old('full_name', $user->full_name) }}" required class="form-input">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input id="contact_number" name="contact_number" type="text" value="{{ old('contact_number', $profile->contact_number) }}" placeholder="+63 9XX XXX XXXX" class="form-input">
                </div>
                <div>
                    <label for="profile_picture" class="form-label">Profile Picture (Optional)</label>
                    <input id="profile_picture" name="profile_picture" type="file" accept="image/*" class="form-input py-2">
                </div>
            </div>

            <div>
                <label for="address" class="form-label">Home Address</label>
                <input id="address" name="address" type="text" value="{{ old('address', $profile->address) }}" placeholder="Street, Barangay, City" class="form-input">
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary">Save Profile Changes</button>
            </div>
        </form>
    </div>
@endsection

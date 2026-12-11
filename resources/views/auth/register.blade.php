@extends('layouts.app')

@section('title', 'Create Account — EcoLoop Tourism')

@section('content')
    <section class="mx-auto max-w-xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="surface-card p-6 sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-eco-700">New Registration</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-ink">Create Your EcoLoop Account</h1>
            <p class="mt-1 text-sm text-muted">Register as a Tourist to book timed destination windows, or as a Local Vendor to apply for LGU accreditation.</p>

            <form method="POST" action="{{ route('register.post') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="full_name" class="form-label">Full Name</label>
                    <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" required class="form-input">
                </div>

                <div>
                    <label for="reg-email" class="form-label">Email Address</label>
                    <input id="reg-email" name="email" type="email" value="{{ old('email') }}" required class="form-input">
                </div>

                <div>
                    <label for="reg-role" class="form-label">Account Type</label>
                    <select id="reg-role" name="role" class="form-input">
                        <option value="tourist" {{ old('role') === 'tourist' ? 'selected' : '' }}>Tourist / Visitor</option>
                        <option value="vendor" {{ old('role') === 'vendor' ? 'selected' : '' }}>Local Vendor (MSME)</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="contact_number" class="form-label">Contact Number</label>
                        <input id="contact_number" name="contact_number" type="text" value="{{ old('contact_number') }}" placeholder="+63 9XX XXX XXXX" class="form-input">
                    </div>
                    <div>
                        <label for="address" class="form-label">City / Address</label>
                        <input id="address" name="address" type="text" value="{{ old('address') }}" placeholder="City, Province" class="form-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="reg-password" class="form-label">Password</label>
                        <input id="reg-password" name="password" type="password" required minlength="6" class="form-input">
                    </div>
                    <div>
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="6" class="form-input">
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full py-2.5">Create Account &rarr;</button>

                <p class="text-center text-xs text-muted pt-2">
                    Already registered? <a href="{{ route('login') }}" class="font-semibold text-ink hover:text-eco-700">Log in here</a>
                </p>
            </form>
        </div>
    </section>
@endsection

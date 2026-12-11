@extends('layouts.app')

@section('title', 'Sign In — EcoLoop Tourism')

@section('content')
    <section class="mx-auto max-w-md px-4 py-14 sm:px-6 sm:py-20">
        <div class="surface-card p-6 sm:p-8">
            <div class="text-center">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="EcoLoop Tourism emblem"
                    class="mx-auto h-14 w-14 rounded-2xl object-cover border border-border"
                >
                <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-eco-700">Account Access</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-ink">Welcome Back</h1>
                <p class="mt-1 text-sm text-muted">Sign in to manage your eco-reservations, destination slots, vendor storefront, or LGU dashboard.</p>
            </div>

            <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="form-input">
                </div>
                <div>
                    <label for="password" class="form-label">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="form-input">
                </div>
                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-muted">
                        <input type="checkbox" name="remember" class="rounded border-border text-eco-700">
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ route('register') }}" class="font-semibold text-ink hover:text-eco-700">Need an account? Sign up</a>
                </div>
                <button type="submit" class="btn-primary w-full py-2.5">Log In &rarr;</button>
            </form>
        </div>
    </section>
@endsection

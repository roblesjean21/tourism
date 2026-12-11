<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EcoLoop Tourism Management System')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen flex flex-col bg-canvas text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Skip to content
    </a>

    <header class="sticky top-0 z-40 border-b border-border bg-surface/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-ink shrink-0 whitespace-nowrap">
                <img src="{{ asset('images/logo.png') }}" alt="EcoLoop Tourism logo" class="h-9 w-9 rounded-xl object-cover border border-border shrink-0">
                <span class="text-base font-bold tracking-tight">EcoLoop <span class="font-normal text-muted">Tourism</span></span>
            </a>

            <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-7 text-sm font-medium text-muted">
                <a href="{{ route('home') }}" class="transition-colors hover:text-ink {{ request()->routeIs('home') ? 'text-ink font-semibold' : '' }}">Home</a>
                <a href="{{ route('destinations.index') }}" class="transition-colors hover:text-ink {{ request()->routeIs('destinations.*') ? 'text-ink font-semibold' : '' }}">Destinations</a>
                <a href="{{ route('safety.public') }}" class="transition-colors hover:text-ink {{ request()->routeIs('safety.public') ? 'text-ink font-semibold' : '' }}">Safety &amp; Advisories</a>
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="transition-colors hover:text-ink">My Workspace</a>
                @endauth
            </nav>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="hidden sm:inline-flex btn-primary text-xs sm:text-sm py-2 px-4 whitespace-nowrap">
                        <span>{{ auth()->user()->role_label }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline">
                        @csrf
                        <button type="submit" class="btn-secondary py-2 px-4 text-xs sm:text-sm whitespace-nowrap">Sign Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex text-sm font-semibold text-ink hover:text-eco-700 px-3 py-2 whitespace-nowrap">Log In</a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex btn-primary py-2 px-4 text-sm whitespace-nowrap">Sign Up</a>
                @endauth

                <button type="button" id="mobile-nav-toggle" aria-expanded="false" aria-controls="mobile-nav-panel" aria-label="Toggle navigation menu" class="md:hidden inline-flex items-center justify-center rounded-xl border border-border p-2 text-ink hover:bg-slate-50">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-nav-panel" class="hidden border-t border-border bg-surface px-4 py-4 md:hidden">
            <div class="flex flex-col gap-3 text-sm font-medium">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-ink hover:bg-slate-50">Home</a>
                <a href="{{ route('destinations.index') }}" class="rounded-lg px-3 py-2 text-ink hover:bg-slate-50">Destinations</a>
                <a href="{{ route('safety.public') }}" class="rounded-lg px-3 py-2 text-ink hover:bg-slate-50">Safety &amp; Advisories</a>
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="rounded-lg px-3 py-2 text-eco-700 font-semibold hover:bg-eco-50">Open {{ auth()->user()->role_label }} Workspace</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left rounded-lg px-3 py-2 text-red-700 hover:bg-red-50">Sign Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-ink hover:bg-slate-50">Log In</a>
                    <a href="{{ route('register') }}" class="rounded-lg px-3 py-2 text-ink font-semibold hover:bg-slate-50">Create Account</a>
                @endauth
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @if(session('success') || session('error') || $errors->any())
            <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6 lg:px-8">
                @if(session('success'))
                    <div role="status" class="flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div role="alert" class="flex items-center justify-between gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-900">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                        <p class="font-semibold">Please correct the highlighted fields:</p>
                        <ul class="mt-1 list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-16 bg-slatebg text-slate-300">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2.5 text-white">
                        <img src="{{ asset('images/logo.png') }}" alt="EcoLoop Tourism logo" class="h-8 w-8 rounded-lg object-cover border border-slate-700 shrink-0">
                        <span class="text-base font-bold">EcoLoop Tourism Management System</span>
                    </div>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-400">
                        Centralized timed-entry reservations, real-time tourist flow monitoring, accredited local vendor integration, and LGU eco-loop safety governance.
                    </p>
                </div>
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-white">Explore</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('destinations.index') }}" class="hover:text-white">All Destinations</a></li>
                        <li><a href="{{ route('safety.public') }}" class="hover:text-white">Safety &amp; Crowd Advisories</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white">Sign In</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white">Register Account</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-white">System Modules</h3>
                    <ul class="mt-3 space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('demo.login', 'tourist') }}" class="hover:text-white">Tourist Portal</a></li>
                        <li><a href="{{ route('demo.login', 'admin_lgu') }}" class="hover:text-white">LGU / Admin Office</a></li>
                        <li><a href="{{ route('demo.login', 'destination_manager') }}" class="hover:text-white">Destination Manager</a></li>
                        <li><a href="{{ route('demo.login', 'vendor') }}" class="hover:text-white">Local Vendor Hub</a></li>
                        <li><a href="{{ route('demo.login', 'safety_personnel') }}" class="hover:text-white">Safety &amp; Emergency</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 border-t border-slate-800 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} EcoLoop Tourism Management System. Sustainable LGU &amp; Community Stewardship.</p>
                <p>Built with Laravel &amp; Real-Time Capacity Controls</p>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var btn = document.getElementById('mobile-nav-toggle');
            var panel = document.getElementById('mobile-nav-panel');
            if (btn && panel) {
                btn.addEventListener('click', function () {
                    var expanded = btn.getAttribute('aria-expanded') === 'true';
                    btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                    panel.classList.toggle('hidden');
                });
            }
        })();
    </script>
</body>
</html>

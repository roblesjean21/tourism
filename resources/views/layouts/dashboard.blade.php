<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Workspace') — EcoLoop Tourism</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-canvas text-ink">
    <a href="#workspace-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Skip to workspace content
    </a>

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Top Bar -->
        <div class="flex items-center justify-between border-b border-border bg-surface px-4 py-3 lg:hidden">
            <a href="{{ auth()->user()->dashboardRoute() }}" class="flex items-center gap-2 font-bold text-ink">
                <img src="{{ asset('images/logo.png') }}" alt="EcoLoop Tourism logo" class="h-8 w-8 rounded-lg object-cover border border-border">
                <span>EcoLoop</span>
            </a>
            <button type="button" id="sidebar-toggle" aria-expanded="false" aria-controls="workspace-sidebar" class="inline-flex items-center gap-1.5 rounded-xl border border-border px-3 py-1.5 text-sm font-medium text-ink">
                <span>Menu</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Sidebar -->
        <aside id="workspace-sidebar" class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 border-r border-border bg-surface z-30">
            <div class="flex items-center justify-between border-b border-border px-5 py-4">
                <a href="{{ auth()->user()->dashboardRoute() }}" class="flex items-center gap-2.5 text-ink">
                    <img src="{{ asset('images/logo.png') }}" alt="EcoLoop Tourism logo" class="h-8 w-8 rounded-lg object-cover border border-border shrink-0">
                    <span class="text-sm font-bold tracking-tight">EcoLoop System</span>
                </a>
            </div>

            <div class="px-5 py-4 border-b border-border bg-slate-50/70">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Active Role</p>
                <p class="mt-0.5 text-sm font-bold text-ink">{{ auth()->user()->full_name }}</p>
                <span class="mt-1.5 inline-flex items-center rounded-full bg-eco-50 px-2.5 py-0.5 text-xs font-semibold text-eco-800 border border-eco-100">
                    {{ auth()->user()->role_label }}
                </span>
            </div>

            <nav aria-label="Workspace navigation" class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
                @php $role = auth()->user()->role; @endphp

                @if($role === 'admin_lgu')
                    <p class="px-3 pt-1 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">LGU Governance</p>
                    <a href="{{ route('lgu.dashboard') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('lgu.dashboard') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Executive Overview</span>
                    </a>
                    <a href="{{ route('lgu.users') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('lgu.users') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>User Accounts</span>
                    </a>
                    <a href="{{ route('lgu.vendors') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('lgu.vendors') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Vendor Accreditation</span>
                    </a>
                    <a href="{{ route('lgu.reports') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('lgu.reports') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Tourism Reports (D6)</span>
                    </a>
                @endif

                @if(in_array($role, ['destination_manager', 'admin_lgu']))
                    <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Site Operations</p>
                    <a href="{{ route('manager.dashboard') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('manager.dashboard') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Manager Overview</span>
                    </a>
                    <a href="{{ route('manager.destinations') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('manager.destinations') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Destinations &amp; Slots</span>
                    </a>
                    <a href="{{ route('manager.reservations') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('manager.reservations') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Reservations (D3)</span>
                    </a>
                    <a href="{{ route('manager.arrivals') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('manager.arrivals') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Visitor Arrivals (D4)</span>
                    </a>
                @endif

                @if(in_array($role, ['safety_personnel', 'admin_lgu']))
                    <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Safety &amp; Emergency</p>
                    <a href="{{ route('safety.dashboard') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('safety.dashboard') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Crowd &amp; Alert Center</span>
                    </a>
                @endif

                @if($role === 'vendor')
                    <p class="px-3 pt-1 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Local Vendor Hub</p>
                    <a href="{{ route('vendor.dashboard') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('vendor.dashboard') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Vendor Storefront (D5)</span>
                    </a>
                    <a href="{{ route('workspace.safety') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('workspace.safety') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Safety Advisories</span>
                    </a>
                @endif

                @if($role === 'tourist')
                    <p class="px-3 pt-1 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Visitor &amp; Discovery</p>
                    <a href="{{ route('tourist.bookings') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('tourist.bookings') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>My Bookings</span>
                    </a>
                    <a href="{{ route('tourist.profile') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('tourist.profile') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>My Profile</span>
                    </a>
                    <a href="{{ route('workspace.destinations.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('workspace.destinations.*') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Browse Destinations</span>
                    </a>
                    <a href="{{ route('workspace.safety') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('workspace.safety') ? 'bg-ink text-white' : 'text-muted hover:bg-slate-100 hover:text-ink' }}">
                        <span>Safety Advisories</span>
                    </a>
                @endif
            </nav>

            <div class="border-t border-border p-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-full border border-border px-4 py-2 text-xs font-semibold text-muted hover:bg-red-50 hover:text-red-700 hover:border-red-200 transition-colors">
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace Content -->
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <header class="border-b border-border bg-surface px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h1 class="text-xl font-bold tracking-tight text-ink">@yield('page_title', 'Workspace')</h1>
                        @hasSection('page_subtitle')
                            <p class="text-sm text-muted">@yield('page_subtitle')</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        @yield('header_actions')
                    </div>
                </div>
            </header>

            <main id="workspace-main" class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-900">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                        <p class="font-semibold">Please review the form errors:</p>
                        <ul class="mt-1 list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            var toggle = document.getElementById('sidebar-toggle');
            var sidebar = document.getElementById('workspace-sidebar');
            if (toggle && sidebar) {
                toggle.addEventListener('click', function () {
                    var isHidden = sidebar.classList.contains('hidden');
                    sidebar.classList.toggle('hidden');
                    sidebar.classList.toggle('fixed');
                    sidebar.classList.toggle('inset-y-0');
                    sidebar.classList.toggle('left-0');
                    sidebar.classList.toggle('w-64');
                    sidebar.classList.toggle('flex');
                    sidebar.classList.toggle('flex-col');
                    toggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                });
            }
        })();
    </script>
</body>
</html>

@extends('layouts.dashboard')

@section('title', 'Safety & Emergency Center')
@section('page_title', 'Safety, Crowd Density & Policy Center')
@section('page_subtitle', 'Monitor real-time eco-loop capacity thresholds and broadcast safety alerts or LGU policy updates.')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Issue Safety Alert Form -->
        <div class="lg:col-span-5 surface-card p-6 h-fit">
            <h2 class="text-base font-bold text-ink">Issue Safety Alert / Policy Update</h2>
            <p class="text-xs text-muted mt-0.5">Published immediately to the public advisories portal and destination booking page.</p>

            <form method="POST" action="{{ route('safety.alerts.store') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="alert-title" class="form-label">Alert Title</label>
                    <input id="alert-title" name="title" type="text" required placeholder="e.g. Trail Sector B Weather Advisory" class="form-input">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="alert-severity" class="form-label">Severity</label>
                        <select id="alert-severity" name="severity" class="form-input">
                            <option value="info">Info</option>
                            <option value="advisory">Advisory</option>
                            <option value="warning">Warning</option>
                            <option value="emergency">Emergency</option>
                        </select>
                    </div>
                    <div>
                        <label for="alert-dest" class="form-label">Target Site</label>
                        <select id="alert-dest" name="destination_id" class="form-input">
                            <option value="">All Municipal Sites</option>
                            @foreach($destinations as $d)
                                <option value="{{ $d->destination_id }}">{{ $d->destination_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label for="alert-msg" class="form-label">Safety Message</label>
                    <textarea id="alert-msg" name="message" rows="3" required class="form-input"></textarea>
                </div>
                <div>
                    <label for="alert-policy" class="form-label">LGU Policy Update (Optional)</label>
                    <input id="alert-policy" name="policy_update" type="text" placeholder="e.g. Ranger escort mandatory until 16:00" class="form-input">
                </div>
                <button type="submit" class="btn-primary w-full py-2.5">Publish Safety Broadcast</button>
            </form>
        </div>

        <!-- Crowd Density & Active Bulletins -->
        <div class="lg:col-span-7 space-y-6">
            <div class="surface-card p-6">
                <h2 class="text-base font-bold text-ink mb-4">Live Site Crowd Density Monitor</h2>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach($destinations as $dest)
                        <div class="rounded-xl border border-border bg-canvas p-3.5 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-bold text-ink">{{ $dest->destination_name }}</span>
                                @include('components.capacity-badge', ['destination' => $dest])
                            </div>
                            <div class="h-2 w-full rounded-full bg-slate-200 overflow-hidden">
                                <div class="h-full rounded-full {{ $dest->utilization_percent >= 90 ? 'bg-red-600' : ($dest->utilization_percent >= 70 ? 'bg-amber-500' : 'bg-eco-600') }}" style="width: {{ $dest->utilization_percent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="surface-card p-6 space-y-4">
                <h2 class="text-base font-bold text-ink">Safety &amp; Policy Bulletin Log</h2>
                @forelse($alerts as $alert)
                    <div class="rounded-xl border border-border bg-canvas p-4 space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                @include('components.status-pill', ['status' => $alert->severity])
                                @include('components.status-pill', ['status' => $alert->status])
                                <span class="text-xs text-muted">{{ $alert->destination ? $alert->destination->destination_name : 'All Sites' }}</span>
                            </div>
                            <form method="POST" action="{{ route('safety.alerts.toggle', $alert->alert_id) }}">
                                @csrf
                                <button type="submit" class="btn-secondary py-1 px-3 text-xs">
                                    {{ $alert->status === 'active' ? 'Mark Resolved' : 'Reopen Alert' }}
                                </button>
                            </form>
                        </div>
                        <h3 class="text-sm font-bold text-ink">{{ $alert->title }}</h3>
                        <p class="text-xs text-muted">{{ $alert->message }}</p>
                        @if($alert->policy_update)
                            <p class="text-xs font-semibold text-eco-800">Policy: {{ $alert->policy_update }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-muted">No safety alerts recorded.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

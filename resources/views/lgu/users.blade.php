@extends('layouts.dashboard')

@section('title', 'User Accounts')
@section('page_title', 'User Accounts & Role Access (D1)')
@section('page_subtitle', 'Manage registered accounts across all five system architecture modules.')

@section('content')
    <div class="surface-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3 text-left">ID</th>
                        <th class="px-5 py-3 text-left">Full Name</th>
                        <th class="px-5 py-3 text-left">Email</th>
                        <th class="px-5 py-3 text-left">Current Role</th>
                        <th class="px-5 py-3 text-left">Assign Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-surface">
                    @foreach($users as $u)
                        <tr>
                            <td class="px-5 py-3 text-xs text-muted">#{{ $u->user_id }}</td>
                            <td class="px-5 py-3 font-semibold text-ink">{{ $u->full_name }}</td>
                            <td class="px-5 py-3 text-muted">{{ $u->email }}</td>
                            <td class="px-5 py-3">
                                <span class="rounded-full border border-border bg-canvas px-2.5 py-0.5 text-xs font-semibold text-ink">{{ $u->role_label }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <form method="POST" action="{{ route('lgu.users.role', $u->user_id) }}" class="flex items-center gap-2">
                                    @csrf
                                    <label for="role-{{ $u->user_id }}" class="sr-only">Role for {{ $u->full_name }}</label>
                                    <select id="role-{{ $u->user_id }}" name="role" class="form-input py-1.5 text-xs w-44">
                                        @foreach($roles as $key => $label)
                                            <option value="{{ $key }}" {{ $u->role === $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-secondary py-1.5 px-3 text-xs">Update</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

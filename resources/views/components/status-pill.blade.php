@php
    $val = strtolower((string) $status);
    $map = [
        'confirmed' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'approved' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'available' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'checked_in' => 'bg-eco-50 text-eco-800 border-eco-100',
        'completed' => 'bg-slate-100 text-slate-800 border-slate-200',
        'checked_out' => 'bg-slate-100 text-slate-800 border-slate-200',
        'resolved' => 'bg-slate-100 text-slate-700 border-slate-200',
        'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
        'advisory' => 'bg-amber-50 text-amber-800 border-amber-200',
        'warning' => 'bg-orange-50 text-orange-800 border-orange-200',
        'maintenance' => 'bg-amber-50 text-amber-800 border-amber-200',
        'cancelled' => 'bg-red-50 text-red-800 border-red-200',
        'suspended' => 'bg-red-50 text-red-800 border-red-200',
        'closed' => 'bg-red-50 text-red-800 border-red-200',
        'full' => 'bg-red-50 text-red-800 border-red-200',
        'no_show' => 'bg-red-50 text-red-800 border-red-200',
        'emergency' => 'bg-red-100 text-red-900 border-red-300',
        'active' => 'bg-red-50 text-red-800 border-red-200',
        'info' => 'bg-sky-50 text-sky-800 border-sky-200',
    ];
    $cls = $map[$val] ?? 'bg-slate-100 text-slate-700 border-slate-200';
@endphp
<span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $cls }}">
    {{ ucwords(str_replace('_', ' ', $val)) }}
</span>

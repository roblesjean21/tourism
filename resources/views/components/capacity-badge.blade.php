@php
    $level = $destination->crowd_level;
    $pct = $destination->utilization_percent;
    if ($destination->status !== 'available') {
        $classes = 'bg-slate-100 text-slate-700 border-slate-200';
        $dot = 'bg-slate-500';
        $label = ucfirst($destination->status);
    } elseif ($pct >= 90) {
        $classes = 'bg-red-50 text-red-800 border-red-200';
        $dot = 'bg-red-600';
        $label = 'Near Capacity (' . $pct . '%)';
    } elseif ($pct >= 70) {
        $classes = 'bg-amber-50 text-amber-800 border-amber-200';
        $dot = 'bg-amber-500';
        $label = 'Moderate (' . $pct . '%)';
    } else {
        $classes = 'bg-emerald-50 text-emerald-800 border-emerald-200';
        $dot = 'bg-emerald-600';
        $label = 'Eco-Safe (' . $pct . '%)';
    }
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold {{ $classes }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}" aria-hidden="true"></span>
    <span>{{ $label }}</span>
</span>

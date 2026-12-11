<div class="surface-card p-5">
    <p class="text-xs font-semibold uppercase tracking-wide text-muted">{{ $label }}</p>
    <p class="mt-2 text-2xl font-bold tracking-tight text-ink">{{ $value }}</p>
    @if(!empty($hint))
        <p class="mt-1 text-xs text-muted">{{ $hint }}</p>
    @endif
</div>

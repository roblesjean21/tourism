<div role="status" class="surface-card p-10 text-center">
    <h3 class="text-base font-semibold text-ink">{{ $title }}</h3>
    <p class="mt-1 text-sm text-muted max-w-md mx-auto">{{ $message }}</p>
    @if(!empty($actionUrl) && !empty($actionLabel))
        <a href="{{ $actionUrl }}" class="btn-primary mt-5">{{ $actionLabel }}</a>
    @endif
</div>

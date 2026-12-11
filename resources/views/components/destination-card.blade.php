<article class="surface-card overflow-hidden flex flex-col transition-colors hover:border-slate-300">
    <a href="{{ route('destinations.show', $destination->destination_id) }}" class="relative block aspect-[4/3] overflow-hidden bg-slate-100">
        <img
            src="{{ $destination->primary_image }}"
            alt="{{ $destination->destination_name }}"
            class="h-full w-full object-cover transition-transform duration-300 hover:scale-105"
            loading="lazy"
        >
        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            @if($destination->category)
                <span class="rounded-full bg-surface/95 px-2.5 py-1 text-xs font-semibold text-ink backdrop-blur">
                    {{ $destination->category }}
                </span>
            @endif
        </div>
        <div class="absolute bottom-3 left-3">
            @include('components.capacity-badge', ['destination' => $destination])
        </div>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start justify-between gap-2">
            <p class="text-xs font-medium text-muted">{{ $destination->location }}</p>
            <span class="inline-flex items-center gap-1 text-xs font-semibold text-ink shrink-0">
                <svg class="h-3.5 w-3.5 text-amber-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                {{ number_format($destination->average_rating, 1) }}
            </span>
        </div>

        <h3 class="mt-1.5 text-lg font-bold tracking-tight text-ink">
            <a href="{{ route('destinations.show', $destination->destination_id) }}" class="hover:text-eco-700">
                {{ $destination->destination_name }}
            </a>
        </h3>

        <p class="mt-2 text-sm text-muted line-clamp-2 flex-1">
            {{ \Illuminate\Support\Str::limit($destination->description, 110) }}
        </p>

        <div class="mt-4 pt-4 border-t border-border flex items-center justify-between">
            <div>
                <span class="text-base font-bold text-ink">&#8369;{{ number_format($destination->price, 0) }}</span>
                <span class="text-xs text-muted">/ visitor</span>
            </div>
            <a href="{{ route('destinations.show', $destination->destination_id) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink hover:text-eco-700">
                <span>Book Now</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</article>

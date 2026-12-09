@props(['p', 'view', 'categoryName' => null])
@php($meta = collect([$categoryName, $p->model])->filter()->join(' · '))
@if ($view === 'list')
    <article wire:key="p-{{ $p->id }}" wire:click="open({{ $p->id }})" class="card flex cursor-pointer gap-3 p-3 transition hover:shadow-md">
        <div class="relative aspect-square w-28 shrink-0 overflow-hidden rounded-xl bg-stone-100 sm:w-36 dark:bg-stone-800">
            @if ($p->cover())
                <img src="{{ $p->cover() }}" alt="{{ $p->name }}" loading="lazy" class="h-full w-full object-cover">
            @endif
        </div>
        <div class="flex min-w-0 flex-1 flex-col">
            <div class="text-[10px] font-bold uppercase tracking-widest text-stone-500">{{ $p->brand }} · {{ $meta }}</div>
            <h3 class="mt-0.5 line-clamp-2 text-sm font-extrabold uppercase">{{ $p->name }}</h3>
            <div class="mt-0.5 text-[10px] text-stone-500">SKU: {{ $p->sku }}</div>
            <div class="mt-auto flex flex-wrap items-end justify-between gap-2 pt-2">
                <div>
                    <x-store.stock :p="$p" />
                    @unless ($p->hasVariants())
                        <x-store.price :p="$p" />
                    @endunless
                </div>
                <div class="w-full sm:w-56"><x-store.add-area :p="$p" /></div>
            </div>
        </div>
    </article>
@else
    @php($compact = $view === 'compact')
    <article wire:key="p-{{ $p->id }}" wire:click="open({{ $p->id }})"
             @class(['card group flex cursor-pointer flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-lg', 'border-red-200 dark:border-red-900/50' => $p->discount > 0])>
        <div class="relative aspect-square overflow-hidden bg-stone-100 dark:bg-stone-800">
            @if ($p->cover())
                <img src="{{ $p->cover() }}" alt="{{ $p->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            @endif
            <x-store.badges :p="$p" />
        </div>
        <div @class(['flex flex-1 flex-col', 'p-2 sm:p-2.5' => $compact, 'p-3 sm:p-4' => ! $compact])>
            <div class="truncate text-[10px] font-bold uppercase tracking-widest text-stone-500">{{ $meta }}</div>
            <h3 @class(['mt-1 line-clamp-2 font-extrabold uppercase', 'text-[11px] sm:text-xs' => $compact, 'text-xs sm:text-sm' => ! $compact])>{{ $p->name }}</h3>
            @if ($p->notes && ! $compact)
                <div class="mt-1 text-[11px] italic text-stone-500">{{ $p->notes }}</div>
            @endif
            <div class="mt-1 text-[10px] text-stone-500">SKU: {{ $p->sku }}</div>
            <div class="mt-auto pt-3">
                <div class="mb-2 flex flex-wrap items-end justify-between gap-x-2 gap-y-0.5">
                    <x-store.stock :p="$p" />
                    @unless ($p->hasVariants())
                        <x-store.price :p="$p" :small="$compact" />
                    @endunless
                </div>
                <x-store.add-area :p="$p" />
            </div>
        </div>
    </article>
@endif

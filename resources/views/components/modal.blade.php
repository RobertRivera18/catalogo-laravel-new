{{-- Modal controlado por Alpine: pasa la expresión que lo abre/cierra en "show" (ej. show="open") --}}
@props(['show', 'close', 'title' => null, 'size' => 'max-w-2xl', 'bare' => false])
<template x-teleport="body">
    <div x-show="{{ $show }}" x-cloak x-transition.opacity
         x-effect="document.body.style.overflow = ({{ $show }}) ? 'hidden' : ''"
         @keydown.escape.window="if ({{ $show }}) { {{ $close }} }"
         class="fixed inset-0 z-50 flex items-end justify-center bg-black/60 p-0 backdrop-blur-sm sm:items-center sm:p-4"
         @click.self="{{ $close }}">
        <div {{ $attributes->merge(['class' => "animate-pop relative max-h-[92vh] w-full $size overflow-y-auto ".($bare ? '' : 'rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl dark:bg-stone-900')]) }}>
            @if ($title)
                <div class="sticky top-0 z-10 flex items-center justify-between border-b border-stone-200 bg-white/95 px-5 py-4 backdrop-blur dark:border-stone-800 dark:bg-stone-900/95">
                    <h2 class="text-base font-bold">{{ $title }}</h2>
                    <button type="button" @click="{{ $close }}" class="grid h-8 w-8 place-items-center rounded-full hover:bg-stone-100 dark:hover:bg-stone-800" aria-label="Cerrar"><x-lucide-x class="size-[18px]" /></button>
                </div>
            @else
                <button type="button" @click="{{ $close }}" class="absolute right-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-white text-stone-900 shadow-lg" aria-label="Cerrar"><x-lucide-x class="size-[18px]" /></button>
            @endif
            {{ $slot }}
        </div>
    </div>
</template>

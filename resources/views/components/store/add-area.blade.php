@props(['p', 'full' => false])
@if ($p->hasVariants())
    <div @class(['grid gap-1.5', 'grid-cols-2 sm:grid-cols-3' => $full, 'grid-cols-2' => ! $full])>
        @foreach ($p->variants as $v)
            <button type="button" wire:click.stop="$dispatch('add-to-cart', { id: {{ $p->id }}, variant: @js($v['label']) })"
                    class="rounded-xl border border-stone-200 bg-stone-50 px-2 py-1.5 text-center transition hover:border-brand hover:bg-brand hover:text-brand-ink dark:border-stone-700 dark:bg-stone-800">
                <div class="text-[10px] font-bold uppercase tracking-wider opacity-70">{{ $v['label'] }}</div>
                <div class="text-sm font-black">{{ money($v['price']) }}</div>
            </button>
        @endforeach
    </div>
@else
    <button type="button" @disabled($p->stock <= 0) wire:click.stop="$dispatch('add-to-cart', { id: {{ $p->id }} })"
            @class(['btn btn-dark w-full rounded-xl text-xs uppercase tracking-wider', 'py-3' => $full, 'py-2' => ! $full])>
        @if ($p->stock <= 0)
            Agotado
        @else
            <x-lucide-plus class="size-3.5" /> Añadir
        @endif
    </button>
@endif

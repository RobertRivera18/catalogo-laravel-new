@props(['p', 'gallery' => true])
<div class="absolute left-3 top-3 flex flex-col items-start gap-1">
    @if ($p->brand)
        <span class="rounded-md bg-white/90 px-2 py-0.5 text-[9px] font-black uppercase tracking-widest text-stone-800 shadow-sm">{{ $p->brand }}</span>
    @endif
    @if ($p->is_new)
        <span class="rounded-md bg-stone-900 px-2 py-0.5 text-[9px] font-black uppercase tracking-widest text-white">Nuevo</span>
    @endif
</div>
@if ($p->discount > 0 && ! $p->hasVariants())
    <span class="absolute right-3 {{ $gallery ? 'top-3' : 'bottom-3' }} grid h-12 w-12 place-items-center rounded-full bg-red-600 text-center text-[10px] font-black leading-none text-white shadow-lg">
        <span>OFF<br>-{{ $p->discount }}%</span>
    </span>
@endif
@if ($gallery && count($p->images ?? []) > 1)
    <span class="absolute bottom-3 right-3 inline-flex items-center gap-1 rounded-md bg-black/60 px-1.5 py-0.5 text-[10px] font-bold text-white">
        <x-lucide-images class="size-[11px]" /> +{{ count($p->images) - 1 }}
    </span>
@endif

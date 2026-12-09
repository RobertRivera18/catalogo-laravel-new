@props(['p'])
@if ($p->hasVariants())
    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">{{ $p->size ? $p->size.' · ' : '' }}Disp.</span>
@elseif ($p->stock <= 0)
    <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Agotado</span>
@else
    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">{{ $p->stock }} {{ $p->stock === 1 ? 'disponible' : 'disponibles' }}</span>
@endif

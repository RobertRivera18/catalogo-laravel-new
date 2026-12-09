@props(['p', 'big' => false, 'small' => false])
<div class="flex flex-wrap items-baseline gap-x-2">
    @if ($p->discount > 0)
        <span @class(['text-stone-400 line-through', 'text-[10px] sm:text-xs' => $small, 'text-xs' => ! $small])>{{ money($p->price) }}</span>
    @endif
    <span @class(['font-black leading-tight', 'text-2xl' => $big, 'text-sm sm:text-base' => $small, 'text-base sm:text-lg' => ! $big && ! $small, 'text-red-600' => $p->discount > 0])>{{ money($p->finalPrice()) }}</span>
</div>

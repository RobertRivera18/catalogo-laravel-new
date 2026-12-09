@props(['p', 'big' => false])
<div class="flex items-baseline gap-2">
    @if ($p->discount > 0)
        <span class="text-xs text-stone-400 line-through">{{ money($p->price) }}</span>
    @endif
    <span @class(['font-black', 'text-2xl' => $big, 'text-lg' => ! $big, 'text-red-600' => $p->discount > 0])>{{ money($p->finalPrice()) }}</span>
</div>

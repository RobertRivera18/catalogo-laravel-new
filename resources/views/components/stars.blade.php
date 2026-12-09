@props(['value' => 0, 'size' => 'size-3.5'])
<div class="flex gap-0.5">
    @for ($n = 1; $n <= 5; $n++)
        <x-lucide-star @class([$size, 'fill-amber-400 text-amber-400' => $n <= $value, 'text-stone-300 dark:text-stone-600' => $n > $value]) />
    @endfor
</div>

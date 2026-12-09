{{-- Interruptor: pasa wire:model / wire:model.live o x-model en los atributos --}}
@props(['label' => ''])
<label class="inline-flex cursor-pointer select-none items-center gap-2.5 text-sm font-medium">
    <input type="checkbox" class="peer sr-only" {{ $attributes }}>
    <span class="relative h-6 w-11 shrink-0 rounded-full bg-stone-300 transition peer-checked:bg-brand after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-all peer-checked:after:left-[22px] dark:bg-stone-700"></span>
    {{ $label }}
</label>

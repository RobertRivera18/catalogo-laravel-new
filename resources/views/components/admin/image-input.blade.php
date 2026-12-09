{{-- Selector de imágenes: subir archivos o pegar URL; permite reordenar y quitar.
     Requiere el trait App\Livewire\Concerns\HandlesImages en el componente. --}}
@props(['key', 'images' => [], 'single' => false, 'max' => 8])
@php($images = array_values(array_filter((array) $images)))
@php($limit = $single ? 1 : $max)
<div>
    <div class="flex flex-wrap gap-2">
        @foreach ($images as $i => $src)
            <div wire:key="img-{{ $key }}-{{ $i }}-{{ md5($src) }}" class="group relative h-24 w-24 overflow-hidden rounded-xl border border-stone-200 bg-stone-100 dark:border-stone-700 dark:bg-stone-800">
                <img src="{{ img_url($src) }}" alt="" class="h-full w-full object-cover">
                @if ($i === 0 && ! $single)
                    <span class="absolute left-1 top-1 rounded bg-black/70 px-1 text-[9px] font-bold text-white">PORTADA</span>
                @endif
                <button type="button" wire:click="removeImage('{{ $key }}', {{ $i }})" class="absolute right-1 top-1 grid h-6 w-6 place-items-center rounded-full bg-black/70 text-white" aria-label="Quitar"><x-lucide-x class="size-[13px]" /></button>
                @if (! $single && count($images) > 1)
                    <div class="absolute bottom-1 left-1 right-1 flex justify-between opacity-0 transition group-hover:opacity-100">
                        <button type="button" wire:click="moveImage('{{ $key }}', {{ $i }}, -1)" class="grid h-6 w-6 place-items-center rounded-full bg-black/70 text-white"><x-lucide-arrow-left class="size-3" /></button>
                        <button type="button" wire:click="moveImage('{{ $key }}', {{ $i }}, 1)" class="grid h-6 w-6 place-items-center rounded-full bg-black/70 text-white"><x-lucide-arrow-right class="size-3" /></button>
                    </div>
                @endif
            </div>
        @endforeach
        @if (count($images) < $limit)
            <label class="grid h-24 w-24 cursor-pointer place-items-center rounded-xl border-2 border-dashed border-stone-300 text-center text-[11px] text-stone-500 hover:border-brand hover:text-brand dark:border-stone-700">
                <x-lucide-loader-circle wire:loading wire:target="uploads.{{ $key }}" class="size-6 animate-spin" />
                <span wire:loading.remove wire:target="uploads.{{ $key }}"><x-lucide-image-plus class="mx-auto mb-1 size-5" />Subir</span>
                <input type="file" accept="image/*" hidden wire:model="uploads.{{ $key }}" @if (! $single) multiple @endif>
            </label>
        @endif
    </div>
    @if (count($images) < $limit)
        <div class="mt-2 flex gap-2">
            <div class="relative flex-1">
                <x-lucide-link-2 class="absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-stone-400" />
                <input class="input pl-8" placeholder="…o pega la URL de una imagen" wire:model="urlInputs.{{ $key }}" wire:keydown.enter.prevent="addImageUrl('{{ $key }}')">
            </div>
            <button type="button" class="btn btn-ghost" wire:click="addImageUrl('{{ $key }}')">Agregar</button>
        </div>
    @endif
    @error('uploads.'.$key)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    @error('uploads.'.$key.'.*')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    @error('urlInputs.'.$key)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

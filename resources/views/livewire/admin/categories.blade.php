<div>
    <x-admin.page-header title="Categorías" subtitle="Se muestran como botones de filtro en el catálogo, en el orden indicado." />
    <form wire:submit="add" class="card mb-4 flex gap-2 p-3">
        <input class="input" placeholder="Nueva categoría (ej. Lentes de sol)" wire:model="name">
        <button class="btn btn-brand shrink-0"><x-lucide-plus class="size-4" /> Agregar</button>
    </form>
    @error('name')<p class="-mt-2 mb-3 text-sm text-red-600">{{ $message }}</p>@enderror

    @if ($list->isEmpty())
        <x-admin.empty>Aún no hay categorías.</x-admin.empty>
    @else
        <div class="card divide-y divide-stone-100 dark:divide-stone-800">
            @foreach ($list as $c)
                <div wire:key="cat-{{ $c->id }}" class="flex flex-wrap items-center gap-3 px-4 py-3">
                    @if ($editId === $c->id)
                        <input class="input w-20" type="number" wire:model="edit.order" title="Orden">
                        <input class="input flex-1" wire:model="edit.name" wire:keydown.enter="save">
                        <button wire:click="save" class="grid h-9 w-9 place-items-center rounded-lg bg-emerald-600 text-white"><x-lucide-check class="size-4" /></button>
                        <button wire:click="$set('editId', null)" class="grid h-9 w-9 place-items-center rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800"><x-lucide-x class="size-4" /></button>
                    @else
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-stone-100 text-xs font-bold dark:bg-stone-800">{{ $c->order }}</span>
                        <div class="flex-1">
                            <div class="font-semibold">{{ $c->name }}</div>
                            <div class="text-xs text-stone-500">{{ $c->products_count }} productos</div>
                        </div>
                        <x-admin.toggle :checked="$c->active" wire:click="toggle({{ $c->id }})" :label="$c->active ? 'Visible' : 'Oculta'" />
                        <button wire:click="startEdit({{ $c->id }})" class="grid h-8 w-8 place-items-center rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800"><x-lucide-pencil class="size-[15px]" /></button>
                        <button wire:click="delete({{ $c->id }})" @if (! $c->products_count) wire:confirm="¿Eliminar la categoría «{{ $c->name }}»?" @endif
                                class="grid h-8 w-8 place-items-center rounded-lg text-red-600 hover:bg-red-50 dark:hover:bg-red-950/40"><x-lucide-trash-2 class="size-[15px]" /></button>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>

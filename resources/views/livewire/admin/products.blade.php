<div x-data="{ form: $wire.entangle('showForm') }">
    <x-admin.page-header title="Productos" :subtitle="$total.' productos · '.$visibleCount.' visibles'">
        <button class="btn btn-brand" wire:click="create"><x-lucide-plus class="size-4" /> Nuevo producto</button>
    </x-admin.page-header>

    <div class="card mb-4 flex flex-wrap gap-2 p-3">
        <div class="relative min-w-56 flex-1">
            <x-lucide-search class="absolute left-3 top-1/2 size-[15px] -translate-y-1/2 text-stone-400" />
            <input class="input pl-9" placeholder="Buscar por nombre, marca, SKU…" wire:model.live.debounce.250ms="q">
        </div>
        <select class="input w-auto" wire:model.live="cat">
            <option value="">Todas las categorías</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
        <select class="input w-auto" wire:model.live="status">
            <option value="">Todos los estados</option>
            <option value="activos">Visibles</option>
            <option value="ocultos">Ocultos</option>
            <option value="agotados">Agotados</option>
            <option value="ofertas">Con descuento</option>
        </select>
    </div>

    @if ($list->isEmpty())
        <x-admin.empty>No hay productos que coincidan.</x-admin.empty>
    @else
        <div class="card overflow-x-auto">
            <table class="w-full min-w-[760px] text-sm">
                <thead class="bg-stone-50 text-left text-xs uppercase tracking-wide text-stone-500 dark:bg-stone-800/50">
                    <tr><th class="px-4 py-3">Producto</th><th class="px-2">Categoría</th><th class="px-2">Precio</th><th class="px-2">Stock</th><th class="px-2">Estado</th><th class="px-4 text-right">Acciones</th></tr>
                </thead>
                <tbody>
                    @foreach ($list as $p)
                        <tr wire:key="row-{{ $p->id }}" @class(['border-t border-stone-100 dark:border-stone-800', 'opacity-55' => ! $p->active])>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-stone-100 dark:bg-stone-800">
                                        @if ($p->cover())<img src="{{ $p->cover() }}" alt="" class="h-full w-full object-cover">@endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="truncate font-semibold">{{ $p->name }}</div>
                                        <div class="text-xs text-stone-500">{{ $p->brand }} · SKU {{ $p->sku ?: '—' }}{{ $p->is_new ? ' · Nuevo' : '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-2 text-stone-600 dark:text-stone-300">{{ $p->category?->name ?? '—' }}<div class="text-xs text-stone-400">{{ $p->model }}</div></td>
                            <td class="px-2">
                                @if ($p->hasVariants())
                                    <span class="text-xs">{{ collect($p->variants)->map(fn ($v) => $v['label'].' '.money($v['price']))->join(' · ') }}</span>
                                @else
                                    <div class="font-bold">{{ money($p->finalPrice()) }}</div>
                                    @if ($p->discount > 0)<div class="text-xs text-red-600">-{{ $p->discount }}% de {{ money($p->price) }}</div>@endif
                                @endif
                            </td>
                            <td class="px-2">
                                @if ($p->hasVariants())
                                    <span class="text-xs text-stone-500">Por presentación</span>
                                @else
                                    <input type="number" min="0" value="{{ $p->stock }}" title="Edita y sal del campo para guardar"
                                           wire:change="setStock({{ $p->id }}, $event.target.value)"
                                           @class(['input w-20 py-1 text-center font-bold', 'text-red-600' => $p->stock <= 0])>
                                @endif
                            </td>
                            <td class="px-2">
                                <button wire:click="toggleActive({{ $p->id }})" @class(['inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' => $p->active,
                                    'bg-stone-200 text-stone-600 dark:bg-stone-700 dark:text-stone-300' => ! $p->active])>
                                    @if ($p->active)<x-lucide-eye class="size-3" /> Visible @else <x-lucide-eye-off class="size-3" /> Oculto @endif
                                </button>
                            </td>
                            <td class="px-4 text-right">
                                <div class="inline-flex gap-1">
                                    <button title="Editar" wire:click="edit({{ $p->id }})" class="grid h-8 w-8 place-items-center rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800"><x-lucide-pencil class="size-[15px]" /></button>
                                    <button title="Duplicar" wire:click="duplicate({{ $p->id }})" class="grid h-8 w-8 place-items-center rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800"><x-lucide-copy class="size-[15px]" /></button>
                                    <button title="Eliminar" wire:click="delete({{ $p->id }})" wire:confirm="¿Eliminar «{{ $p->name }}»? Esta acción no se puede deshacer."
                                            class="grid h-8 w-8 place-items-center rounded-lg text-red-600 hover:bg-red-50 dark:hover:bg-red-950/40"><x-lucide-trash-2 class="size-[15px]" /></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- Formulario --}}
    <x-modal show="form" close="form = false" :title="$editingId ? 'Editar producto' : 'Nuevo producto'" size="max-w-3xl">
        <form wire:submit="save" class="space-y-5 p-5">
            <x-admin.field label="Imágenes" hint="La primera es la portada. Se comprimen automáticamente.">
                <x-admin.image-input key="images" :images="$form['images']" />
            </x-admin.field>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.field label="Nombre *" class="sm:col-span-2" error="form.name"><input class="input" wire:model="form.name"></x-admin.field>
                <x-admin.field label="Marca">
                    <input class="input" list="dl-brands" wire:model="form.brand">
                    <datalist id="dl-brands">@foreach ($brands as $b)<option value="{{ $b }}"></option>@endforeach</datalist>
                </x-admin.field>
                <x-admin.field label="SKU / código"><input class="input" wire:model="form.sku"></x-admin.field>
                <x-admin.field label="Categoría">
                    <select class="input" wire:model="form.category_id">
                        <option value="">— Sin categoría —</option>
                        @foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                    </select>
                </x-admin.field>
                <x-admin.field label="Modelo / línea" hint="Aparece en el filtro «Modelos».">
                    <input class="input" list="dl-models" wire:model="form.model">
                    <datalist id="dl-models">@foreach ($models as $m)<option value="{{ $m }}"></option>@endforeach</datalist>
                </x-admin.field>
                <x-admin.field label="Género">
                    <select class="input" wire:model="form.gender">
                        @foreach (genders() as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach
                    </select>
                </x-admin.field>
                <x-admin.field label="Orden" hint="Menor número = aparece primero en «Recomendado».">
                    <input class="input" type="number" wire:model="form.order">
                </x-admin.field>
            </div>

            <div class="rounded-2xl border border-stone-200 p-4 dark:border-stone-800">
                <x-admin.toggle wire:model.live="withVariants" label="Se vende por presentaciones (ej. decants 5ML / 10ML)" />
                @if ($withVariants)
                    <div class="mt-4 space-y-2">
                        <x-admin.field label="Tamaño del frasco original" hint="Ej: 100 ml"><input class="input" wire:model="form.size"></x-admin.field>
                        @foreach ($form['variants'] as $i => $v)
                            <div wire:key="var-{{ $i }}" class="flex gap-2">
                                <input class="input" placeholder="Presentación (5ML)" wire:model="form.variants.{{ $i }}.label">
                                <input class="input w-32" type="number" step="0.01" placeholder="Precio" wire:model="form.variants.{{ $i }}.price">
                                <button type="button" class="btn btn-ghost px-3" wire:click="removeVariant({{ $i }})"><x-lucide-trash-2 class="size-[15px]" /></button>
                            </div>
                        @endforeach
                        <button type="button" class="btn btn-ghost text-xs" wire:click="addVariant"><x-lucide-plus class="size-3.5" /> Agregar presentación</button>
                        @error('form.variants')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                @else
                    <div class="mt-4 grid gap-4 sm:grid-cols-3" x-data>
                        <x-admin.field label="Precio *" error="form.price"><input class="input" type="number" step="0.01" wire:model="form.price"></x-admin.field>
                        <x-admin.field label="Descuento %" error="form.discount">
                            <input class="input" type="number" min="0" max="90" wire:model="form.discount">
                            <p class="mt-1 text-[11px] text-stone-500"
                               x-text="Number($wire.form.discount) > 0 && Number($wire.form.price) > 0
                                   ? 'Precio final: ' + (Math.round($wire.form.price * (100 - $wire.form.discount)) / 100).toFixed(2)
                                   : 'Aparece en «Ofertas»'"></p>
                        </x-admin.field>
                        <x-admin.field label="Stock"><input class="input" type="number" min="0" wire:model="form.stock"></x-admin.field>
                    </div>
                @endif
            </div>

            <x-admin.field label="Notas cortas" hint="Ej: Dulce, ambarado, intenso"><input class="input" wire:model="form.notes"></x-admin.field>
            <x-admin.field label="Descripción"><textarea class="input" rows="4" wire:model="form.description"></textarea></x-admin.field>
            <div class="flex flex-wrap gap-6">
                <x-admin.toggle wire:model="form.active" label="Visible en la tienda" />
                <x-admin.toggle wire:model="form.is_new" label="Etiqueta «Nuevo»" />
            </div>
            <div class="sticky bottom-0 -mx-5 -mb-5 flex justify-end gap-2 border-t border-stone-200 bg-white p-4 dark:border-stone-800 dark:bg-stone-900">
                <button type="button" class="btn btn-ghost" @click="form = false">Cancelar</button>
                <button class="btn btn-brand" wire:loading.attr="disabled" wire:target="save">
                    <span wire:loading.remove wire:target="save">Guardar producto</span><span wire:loading wire:target="save">Guardando…</span>
                </button>
            </div>
        </form>
    </x-modal>
</div>

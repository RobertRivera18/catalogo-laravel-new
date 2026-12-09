<div>
    <x-admin.page-header title="Banners y sorteo" subtitle="Promociones que aparecen en la tienda." />
    <div class="space-y-4">
        <section class="card p-5">
            <div class="mb-1 flex items-center justify-between">
                <h2 class="text-lg font-bold">Banners del popup</h2>
                <button class="btn btn-brand py-2 text-xs" wire:click="addBanner"><x-lucide-plus class="size-3.5" /> Agregar banner</button>
            </div>
            <p class="mb-4 text-sm text-stone-500">Se muestran al abrir la tienda (una vez por visita), en formato vertical. Recomendado: 800×1000 px.</p>
            @if ($banners->isEmpty())
                <p class="text-sm text-stone-500">Sin banners: el popup no aparece.</p>
            @endif
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($banners as $b)
                    <div wire:key="bn-{{ $b->id }}" class="rounded-2xl border border-stone-200 p-4 dark:border-stone-800">
                        <x-admin.image-input :key="'banner_'.$b->id" :images="[$b->image_url]" single />
                        <div class="mt-3 grid grid-cols-[1fr_80px] gap-2">
                            <x-admin.field label="Enlace al hacer clic (opcional)">
                                <input class="input" value="{{ $b->link }}" placeholder="https://…" wire:change="patchBanner({{ $b->id }}, 'link', $event.target.value)">
                            </x-admin.field>
                            <x-admin.field label="Orden">
                                <input class="input" type="number" value="{{ $b->order }}" wire:change="patchBanner({{ $b->id }}, 'order', $event.target.value)">
                            </x-admin.field>
                        </div>
                        <div class="mt-3 flex items-center justify-between">
                            <x-admin.toggle :checked="$b->active" wire:change="patchBanner({{ $b->id }}, 'active', $event.target.checked)" :label="$b->active ? 'Activo' : 'Inactivo'" />
                            <button wire:click="deleteBanner({{ $b->id }})" wire:confirm="¿Eliminar banner?" class="btn btn-ghost py-1.5 text-xs text-red-600"><x-lucide-trash-2 class="size-3.5" /> Eliminar</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <form wire:submit="saveRaffle" class="card p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold">Sorteo</h2>
                <x-admin.toggle wire:model.live="r.active" :label="$r['active'] ? 'Activo' : 'Inactivo'" />
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.field label="Título"><input class="input" wire:model="r.title"></x-admin.field>
                <x-admin.field label="Premio"><input class="input" wire:model="r.prize"></x-admin.field>
                <x-admin.field label="Fecha y hora del sorteo" error="r.endDate"><input class="input" type="datetime-local" wire:model="r.endDate"></x-admin.field>
                <div class="grid grid-cols-2 gap-3">
                    <x-admin.field label="$ por cupón" error="r.ticketAmount"><input class="input" type="number" step="0.01" wire:model="r.ticketAmount"></x-admin.field>
                    <x-admin.field label="Participantes" error="r.participants"><input class="input" type="number" wire:model="r.participants"></x-admin.field>
                </div>
                <x-admin.field label="Términos y condiciones" class="sm:col-span-2"><textarea class="input" rows="3" wire:model="r.terms"></textarea></x-admin.field>
                <x-admin.field label="Collage de participantes (opcional)" class="sm:col-span-2">
                    <x-admin.image-input key="collageUrl" :images="[$r['collageUrl']]" single />
                </x-admin.field>
            </div>
            <div class="mt-4 flex items-center justify-end gap-3">
                <button class="btn btn-brand">Guardar sorteo</button>
            </div>
        </form>
    </div>
</div>

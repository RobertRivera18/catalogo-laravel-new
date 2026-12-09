<form wire:submit="save">
    <x-admin.page-header title="Ajustes de la tienda" subtitle="Marca, contacto y textos del catálogo.">
        @if (session('saved'))
            <span class="self-center text-sm text-emerald-600" x-data x-init="setTimeout(() => $el.remove(), 2500)">Guardado ✓</span>
        @endif
        <button class="btn btn-brand" wire:loading.attr="disabled" wire:target="save">Guardar cambios</button>
    </x-admin.page-header>

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 p-3 text-sm text-red-700 dark:bg-red-950/40 dark:text-red-300">{{ $errors->first() }}</div>
    @endif

    <div class="space-y-4">
        <section class="card grid gap-4 p-5 sm:grid-cols-2">
            <h2 class="text-lg font-bold sm:col-span-2">Marca</h2>
            <x-admin.field label="Nombre de la tienda" error="s.name"><input class="input" wire:model="s.name"></x-admin.field>
            <x-admin.field label="Subtítulo bajo el nombre"><input class="input" wire:model="s.tagline"></x-admin.field>
            <x-admin.field label="Logo" hint="Cuadrado, fondo transparente o blanco.">
                <x-admin.image-input key="logoUrl" :images="[$s['logoUrl']]" single />
            </x-admin.field>
            <x-admin.field label="Color principal" hint="Botones, etiquetas y acentos." error="s.brandColor">
                <div class="flex items-center gap-3">
                    <input type="color" wire:model.live="s.brandColor" class="h-11 w-16 cursor-pointer rounded-lg border border-stone-300 bg-transparent">
                    <input class="input" wire:model.live.debounce.400ms="s.brandColor">
                </div>
            </x-admin.field>
        </section>

        <section class="card grid gap-4 p-5 sm:grid-cols-2">
            <h2 class="text-lg font-bold sm:col-span-2">Contacto y redes</h2>
            <x-admin.field label="WhatsApp para pedidos" hint="Ej. 0991234567 o 593991234567"><input class="input" wire:model="s.whatsapp" placeholder="0991234567"></x-admin.field>
            <x-admin.field label="Instagram (URL)" error="s.instagram"><input class="input" wire:model="s.instagram" placeholder="https://instagram.com/tutienda"></x-admin.field>
            <x-admin.field label="Facebook (URL)" error="s.facebook"><input class="input" wire:model="s.facebook"></x-admin.field>
            <x-admin.field label="TikTok (URL)" error="s.tiktok"><input class="input" wire:model="s.tiktok"></x-admin.field>
        </section>

        <section class="card grid gap-4 p-5 sm:grid-cols-2">
            <h2 class="text-lg font-bold sm:col-span-2">Portada</h2>
            <x-admin.field label="Etiqueta 1"><input class="input" wire:model="s.heroBadge" placeholder="Elegancia · Estilo · Presencia"></x-admin.field>
            <x-admin.field label="Etiqueta 2 (color de marca)"><input class="input" wire:model="s.heroTag" placeholder="Colección navideña"></x-admin.field>
            <x-admin.field label="Título" hint="Usa Enter para saltar de línea."><textarea class="input" rows="2" wire:model="s.heroTitle"></textarea></x-admin.field>
            <x-admin.field label="Texto"><textarea class="input" rows="2" wire:model="s.heroSubtitle"></textarea></x-admin.field>
            <x-admin.field label="Imagen de fondo (opcional)" class="sm:col-span-2">
                <x-admin.image-input key="heroImage" :images="[$s['heroImage']]" single />
            </x-admin.field>
        </section>

        <section class="card grid gap-4 p-5 sm:grid-cols-3">
            <h2 class="text-lg font-bold sm:col-span-3">Catálogo</h2>
            <x-admin.field label="Moneda">
                <select class="input" wire:model="s.currency">
                    @foreach (\App\Livewire\Admin\Settings::CURRENCIES as $c)<option>{{ $c }}</option>@endforeach
                </select>
            </x-admin.field>
            <x-admin.field label="Productos por página" error="s.pageSize"><input class="input" type="number" min="6" wire:model="s.pageSize"></x-admin.field>
            <x-admin.field label="Texto del pie de página"><input class="input" wire:model="s.footerText"></x-admin.field>
            <div class="sm:col-span-3"><x-admin.toggle wire:model="s.snow" label="Efecto de copos de nieve (temporada navideña)" /></div>
        </section>

        <section class="card flex flex-wrap items-center justify-between gap-3 p-5">
            <div>
                <h2 class="font-bold">Datos de ejemplo</h2>
                <p class="text-sm text-stone-500">Borra todo el catálogo, pedidos, reseñas y ajustes, y vuelve a cargar los datos de demostración.</p>
            </div>
            <button type="button" class="btn btn-ghost" wire:click="restoreDemo"
                    wire:confirm="Se borrarán TODOS los productos, categorías, pedidos, reseñas, banners y ajustes actuales y se cargarán los de ejemplo. No se puede deshacer. ¿Continuar?">
                <x-lucide-rotate-ccw class="size-[15px]" /> Restaurar datos de ejemplo
            </button>
        </section>
    </div>
</form>

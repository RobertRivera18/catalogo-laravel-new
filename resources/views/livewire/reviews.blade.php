<section id="resenas" class="mx-auto max-w-7xl scroll-mt-28 px-4 py-14" x-data="{ open: false, photo: null }">
    <div class="text-center">
        <div class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand">Opiniones verificadas · {{ $store['name'] }}</div>
        <h2 class="mt-2 font-display text-3xl uppercase sm:text-4xl">La confianza se demuestra en cada entrega</h2>
        <p class="mx-auto mt-2 max-w-xl text-sm text-stone-500">Experiencias reales de clientes con productos 100% originales.</p>
    </div>

    <div class="mt-8 grid gap-4 lg:grid-cols-3">
        <div class="card p-6 text-center">
            <div class="font-display text-6xl">{{ number_format($avg, 1) }}</div>
            <div class="mt-2 flex justify-center"><x-stars :value="round($avg)" size="size-5" /></div>
            <div class="mt-1 text-sm text-stone-500">{{ $count ? $count.' '.($count === 1 ? 'reseña' : 'reseñas') : 'Sé el primero en opinar' }}</div>
            <button @click="open = true; $wire.restart()" class="btn btn-brand mt-5 w-full text-xs uppercase tracking-wider">Dejar mi reseña</button>
        </div>
        <div class="card p-6">
            <div class="mb-3 text-xs font-bold uppercase tracking-widest text-stone-500">Desglose de calificaciones</div>
            @foreach ([5, 4, 3, 2, 1] as $n)
                <div class="mb-2 flex items-center gap-3 text-sm">
                    <span class="w-3 font-bold">{{ $n }}</span>
                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-stone-200 dark:bg-stone-800"><div class="h-full rounded-full bg-amber-400" style="width: {{ $pct($n) }}%"></div></div>
                    <span class="w-9 text-right text-xs text-stone-500">{{ $pct($n) }}%</span>
                </div>
            @endforeach
            <div class="mt-4 text-xs text-stone-500">{{ $store['footerText'] }} · {{ $allPhotos->count() }} fotos reales</div>
        </div>
        <div class="card p-6">
            <div class="mb-3 flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-stone-500"><x-lucide-camera class="size-3.5" /> Fotos de clientes</div>
            @if ($allPhotos->count())
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($allPhotos->take(9) as $src)
                        <button @click="photo = @js($src)" class="aspect-square overflow-hidden rounded-lg"><img src="{{ $src }}" alt="" class="h-full w-full object-cover"></button>
                    @endforeach
                </div>
            @else
                <div class="grid h-32 place-items-center rounded-xl border-2 border-dashed border-stone-200 text-center text-sm text-stone-500 dark:border-stone-800">
                    <div>Comparte fotos de tu pedido<br><span class="text-xs">Sube hasta 3 imágenes al dejar tu reseña</span></div>
                </div>
            @endif
        </div>
    </div>

    @if ($count)
        <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($reviews->take(9) as $r)
                <article wire:key="rv-{{ $r->id }}" class="card p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-bold">{{ $r->name }}</div>
                            @if ($r->city)<div class="text-xs text-stone-500">{{ $r->city }}</div>@endif
                        </div>
                        <x-stars :value="$r->rating" />
                    </div>
                    <p class="mt-3 text-sm text-stone-600 dark:text-stone-300">{{ $r->comment }}</p>
                    @if (count($r->photos ?? []))
                        <div class="mt-3 flex gap-2">
                            @foreach ($r->photos as $src)
                                <button @click="photo = @js(img_url($src))" class="h-14 w-14 overflow-hidden rounded-lg"><img src="{{ img_url($src) }}" alt="" class="h-full w-full object-cover"></button>
                            @endforeach
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @endif

    {{-- Formulario --}}
    <x-modal show="open" close="open = false" title="Dejar mi reseña" size="max-w-lg">
        @if ($done)
            <div class="p-8 text-center">
                <div class="mx-auto mb-3 grid h-14 w-14 place-items-center rounded-full bg-emerald-100 text-emerald-600"><x-lucide-star class="size-6 fill-current" /></div>
                <h3 class="text-lg font-bold">¡Gracias por tu reseña!</h3>
                <p class="mt-1 text-sm text-stone-500">La publicaremos después de revisarla.</p>
                <button @click="open = false" class="btn btn-dark mt-5">Cerrar</button>
            </div>
        @else
            <form wire:submit="submit" class="space-y-3 p-5">
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="label">Nombre *</label><input class="input" wire:model="form.name" maxlength="60"></div>
                    <div><label class="label">Ciudad</label><input class="input" wire:model="form.city" maxlength="40"></div>
                </div>
                <div>
                    <label class="label">Calificación</label>
                    <div class="flex gap-0.5">
                        @for ($n = 1; $n <= 5; $n++)
                            <button type="button" wire:click="setRating({{ $n }})" aria-label="{{ $n }} estrellas">
                                <x-lucide-star @class(['size-[26px]', 'fill-amber-400 text-amber-400' => $n <= $form['rating'], 'text-stone-300 dark:text-stone-600' => $n > $form['rating']]) />
                            </button>
                        @endfor
                    </div>
                </div>
                <div><label class="label">Tu opinión *</label><textarea class="input" rows="4" maxlength="800" wire:model="form.comment"></textarea></div>
                <div>
                    <label class="label">Fotos (hasta 3)</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($photos as $k => $file)
                            <div wire:key="ph-{{ $k }}" class="relative h-20 w-20 overflow-hidden rounded-xl">
                                <img src="{{ $file->temporaryUrl() }}" alt="" class="h-full w-full object-cover">
                                <button type="button" wire:click="removePhoto({{ $k }})" class="absolute right-1 top-1 grid h-5 w-5 place-items-center rounded-full bg-black/70 text-white"><x-lucide-x class="size-3" /></button>
                            </div>
                        @endforeach
                        @if (count($photos) < 3)
                            <label class="grid h-20 w-20 cursor-pointer place-items-center rounded-xl border-2 border-dashed border-stone-300 text-stone-400 hover:border-brand hover:text-brand dark:border-stone-700">
                                <x-lucide-loader-circle wire:loading wire:target="newPhotos" class="size-5 animate-spin" />
                                <x-lucide-image-plus wire:loading.remove wire:target="newPhotos" class="size-5" />
                                <input type="file" accept="image/*" multiple hidden wire:model="newPhotos">
                            </label>
                        @endif
                    </div>
                </div>
                @if ($errors->any())
                    <p class="text-sm text-red-600">{{ $errors->first() }}</p>
                @endif
                <button class="btn btn-brand w-full py-3" wire:loading.attr="disabled" wire:target="submit">
                    <span wire:loading.remove wire:target="submit">Publicar reseña</span>
                    <span wire:loading wire:target="submit">Enviando…</span>
                </button>
            </form>
        @endif
    </x-modal>

    <x-modal show="photo" close="photo = null" size="max-w-2xl" bare>
        <img :src="photo" alt="" class="w-full rounded-2xl">
    </x-modal>
</section>

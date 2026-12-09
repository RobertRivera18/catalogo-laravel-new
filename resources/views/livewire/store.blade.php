<div class="min-h-screen">
    @if ($store['snow'])
        <x-store.snow />
    @endif

    {{-- ===================== Encabezado ===================== --}}
    @php
        $socials = array_filter([
            ['href' => $store['instagram'], 'icon' => 'icons.instagram', 'label' => 'Instagram', 'cls' => 'text-pink-600'],
            ['href' => $store['facebook'], 'icon' => 'icons.facebook', 'label' => 'Facebook', 'cls' => 'text-blue-600'],
            ['href' => $store['tiktok'], 'icon' => 'icons.tiktok', 'label' => 'TikTok', 'cls' => 'text-stone-900 dark:text-white'],
        ], fn ($s) => $s['href']);
    @endphp
    <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/90 backdrop-blur dark:border-stone-800 dark:bg-stone-950/90">
        <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
                <x-logo />
                <div class="min-w-0">
                    <div class="truncate font-display text-base uppercase leading-tight">{{ $store['name'] }}</div>
                    <div class="truncate text-[10px] font-semibold uppercase tracking-[0.2em] text-stone-500">{{ $store['tagline'] }}</div>
                </div>
            </a>
            <div class="ml-auto flex items-center gap-2">
                <div class="hidden rounded-xl border border-stone-200 p-1 sm:flex dark:border-stone-700">
                    <button @click="dark = false" title="Modo claro" aria-label="Modo claro"
                            :class="!dark ? 'bg-stone-900 text-white shadow dark:bg-white dark:text-stone-900' : 'text-stone-500'"
                            class="grid h-8 w-8 place-items-center rounded-lg transition"><x-lucide-sun class="size-[15px]" /></button>
                    <button @click="dark = true" title="Modo oscuro" aria-label="Modo oscuro"
                            :class="dark ? 'bg-stone-900 text-white shadow dark:bg-white dark:text-stone-900' : 'text-stone-500'"
                            class="grid h-8 w-8 place-items-center rounded-lg transition"><x-lucide-moon class="size-[15px]" /></button>
                </div>
                <button @click="dark = !dark" class="grid h-10 w-10 place-items-center rounded-xl border border-stone-200 sm:hidden dark:border-stone-700" aria-label="Cambiar tema">
                    <x-lucide-sun x-show="dark" class="size-4" /><x-lucide-moon x-show="!dark" class="size-4" />
                </button>
                <button @click="$dispatch('open-cart')" class="btn btn-brand relative h-10 rounded-xl px-4 text-xs uppercase tracking-wider">
                    <x-lucide-shopping-bag class="size-4" /> <span class="hidden sm:inline">Mi bolsa</span>
                    <span x-show="$store.cart.count > 0" x-cloak x-text="$store.cart.count"
                          class="absolute -right-2 -top-2 grid h-5 min-w-5 place-items-center rounded-full bg-amber-400 px-1 text-[10px] font-bold text-stone-900"></span>
                </button>
            </div>
        </div>
        <div class="mx-auto flex max-w-7xl items-center gap-2 px-4 pb-2.5">
            @if (count($socials))
                <span class="hidden text-[10px] font-bold uppercase tracking-widest text-stone-500 min-[400px]:inline">Redes:</span>
            @endif
            @foreach ($socials as $s)
                <a href="{{ $s['href'] }}" target="_blank" rel="noreferrer" aria-label="{{ $s['label'] }}"
                   class="grid h-8 w-8 place-items-center rounded-lg border border-stone-200 bg-white dark:border-stone-700 dark:bg-stone-900 {{ $s['cls'] }}">
                    <x-dynamic-component :component="$s['icon']" class="size-[15px]" />
                </a>
            @endforeach
            <div class="ml-auto flex gap-2">
                <button @click="shareStore(@js($store['name']))" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-stone-200 px-3 text-[10px] font-bold uppercase tracking-wider dark:border-stone-700">
                    <x-lucide-share-2 class="size-[13px]" /> <span class="hidden min-[360px]:inline">Compartir</span>
                </button>
                <a href="#resenas" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-amber-300 bg-amber-50 px-3 text-[10px] font-bold uppercase tracking-wider text-amber-700 dark:border-amber-500/40 dark:bg-amber-500/10 dark:text-amber-300">
                    <x-lucide-star class="size-[13px] fill-current" /> Reseñas
                </a>
            </div>
        </div>
    </header>

    {{-- ===================== Portada + filtros ===================== --}}
    <section class="relative overflow-hidden bg-stone-950 text-white">
        @if ($store['heroImage'])
            <img src="{{ img_url($store['heroImage']) }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-30">
        @else
            <div class="absolute inset-0 opacity-60" style="background: radial-gradient(circle at 80% 0%, var(--brand) 0%, transparent 45%), radial-gradient(circle at 0% 100%, #44403c 0%, transparent 50%)"></div>
        @endif
        <div class="relative mx-auto max-w-7xl px-4 pb-6 pt-8 sm:pt-14">
            <div class="flex flex-wrap gap-2">
                @if ($store['heroBadge'])
                    <span class="rounded-full border border-white/30 bg-white/5 px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em]">{{ $store['heroBadge'] }}</span>
                @endif
                @if ($store['heroTag'])
                    <span class="rounded-full bg-brand px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-brand-ink">{{ $store['heroTag'] }}</span>
                @endif
            </div>
            <h1 class="mt-5 break-words font-display text-[2rem] uppercase leading-[0.95] min-[400px]:text-4xl sm:text-5xl lg:text-6xl">
                @foreach (preg_split("/\r?\n/", (string) $store['heroTitle']) as $line)
                    <span class="block">{{ $line }}</span>
                @endforeach
            </h1>
            @if ($store['heroSubtitle'])
                <p class="mt-4 max-w-xl text-sm text-white/75 sm:text-base">{{ $store['heroSubtitle'] }}</p>
            @endif

            <div class="mt-6 rounded-2xl border border-white/10 bg-stone-900/80 p-3 shadow-2xl backdrop-blur sm:mt-8 sm:p-4">
                <label class="relative block">
                    <x-lucide-search class="absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-white/40" />
                    <input wire:model.live.debounce.300ms="q" placeholder="Buscar producto, marca, modelo, SKU..."
                           class="h-12 w-full rounded-xl border border-white/10 bg-white/5 pl-10 pr-10 text-sm text-white outline-none placeholder:text-white/40 focus:border-white/30">
                    @if ($q)
                        <button wire:click="$set('q', '')" class="absolute right-3 top-1/2 -translate-y-1/2 text-white/50 hover:text-white" aria-label="Limpiar búsqueda"><x-lucide-x class="size-4" /></button>
                    @endif
                </label>

                <div class="mt-3 flex flex-wrap gap-3">
                    <div class="relative min-w-40 flex-1">
                        <select wire:model.live="sort" class="h-11 w-full appearance-none rounded-xl border border-white/10 bg-white/5 px-4 text-xs font-bold uppercase tracking-wider text-white outline-none [&>option]:text-stone-900">
                            @foreach (\App\Livewire\Store::SORTS as $k => $label)
                                <option value="{{ $k }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-lucide-chevron-down class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-white/50" />
                    </div>
                    <div class="flex rounded-xl border border-white/10 bg-white/5 p-1">
                        @foreach ([['list', 'lucide-list', 'Lista'], ['compact', 'lucide-grid-3x3', 'Cuadrícula compacta'], ['grid', 'lucide-grid-2x2', 'Cuadrícula'], ['large', 'lucide-square', 'Grande']] as [$id, $icon, $label])
                            <button wire:click="setView('{{ $id }}')" title="{{ $label }}" aria-label="{{ $label }}"
                                    @class(['grid h-9 w-10 place-items-center rounded-lg transition', 'bg-white text-stone-900' => $view === $id, 'text-white/70 hover:text-white' => $view !== $id])>
                                <x-dynamic-component :component="$icon" class="size-4" />
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="no-scrollbar mt-4 flex gap-2 overflow-x-auto pb-1">
                    <button wire:click="setCat('all')" @class(['chip shrink-0', 'chip-on' => $cat === 'all', 'chip-off' => $cat !== 'all'])>Todos</button>
                    @foreach ($this->categories as $c)
                        <button wire:key="cat-{{ $c->id }}" wire:click="setCat('{{ $c->id }}')" @class(['chip shrink-0', 'chip-on' => $cat === (string) $c->id, 'chip-off' => $cat !== (string) $c->id])>{{ $c->name }}</button>
                    @endforeach
                    <button wire:click="setCat('ofertas')" @class(['chip shrink-0', 'border-red-500 bg-red-500 text-white' => $cat === 'ofertas', 'border-red-500/60 text-red-400 hover:bg-red-500/10' => $cat !== 'ofertas'])>
                        <x-lucide-tag class="size-3" /> Ofertas
                    </button>
                </div>

                @if (count($this->models))
                    <div class="relative mt-3 border-t border-white/10 pt-3">
                        <x-lucide-layers class="pointer-events-none absolute left-3.5 top-[calc(50%+6px)] size-3.5 -translate-y-1/2 text-white/60" />
                        <select wire:model.live="model" class="h-11 w-full appearance-none rounded-xl border border-white/10 bg-white/5 pl-9 pr-4 text-xs font-bold uppercase tracking-wider text-white outline-none [&>option]:text-stone-900">
                            <option value="">Modelos / líneas (todas)</option>
                            @foreach ($this->models as $m)
                                <option value="{{ $m }}">{{ $m }}</option>
                            @endforeach
                        </select>
                        <x-lucide-chevron-down class="pointer-events-none absolute right-3 top-[calc(50%+6px)] size-4 -translate-y-1/2 text-white/50" />
                    </div>
                @endif

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="mr-1 text-[10px] font-bold uppercase tracking-widest text-white/50">Género:</span>
                    @foreach ([['hombre', 'lucide-mars', 'Hombre'], ['mujer', 'lucide-venus', 'Mujer'], ['unisex', 'lucide-venus-and-mars', 'Unisex']] as [$g, $icon, $label])
                        <button wire:click="toggleGender('{{ $g }}')" @class(['chip', 'chip-on' => $gender === $g, 'chip-off' => $gender !== $g])>
                            <x-dynamic-component :component="$icon" class="size-3" /> {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== Catálogo ===================== --}}
    <main class="relative z-10 mx-auto max-w-7xl px-3 py-6 sm:px-4 sm:py-8">
        <div class="mb-4 flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-stone-500">
            Mostrando {{ $shown->count() }} de {{ $filtered->count() }} {{ $filtered->count() === 1 ? 'pieza' : 'piezas' }}
            <x-lucide-loader-circle wire:loading class="size-3.5 animate-spin" />
        </div>

        @if ($filtered->isEmpty())
            <div class="card grid place-items-center p-12 text-center text-stone-500">
                <x-lucide-package-search class="mb-3 size-10 opacity-50" />
                <p class="font-semibold">No encontramos productos con esos filtros.</p>
                <button wire:click="clearFilters" class="btn btn-ghost mt-4">Limpiar filtros</button>
            </div>
        @else
            <div class="grid {{ \App\Livewire\Store::GRID[$view] ?? \App\Livewire\Store::GRID['grid'] }}">
                @foreach ($shown as $p)
                    <x-store.product-card :p="$p" :view="$view" :category-name="$catName[$p->category_id] ?? null" wire:key="card-{{ $p->id }}" />
                @endforeach
            </div>
        @endif

        @if ($remaining > 0)
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <button wire:click="more" class="btn btn-dark px-6 text-xs uppercase tracking-wider">Descubrir más ({{ $remaining }} restantes)</button>
                <button wire:click="showAll" class="btn btn-ghost px-6 text-xs uppercase tracking-wider">Ver todos</button>
            </div>
        @endif
    </main>

    <livewire:reviews />

    <footer class="border-t border-stone-200 bg-white py-10 dark:border-stone-800 dark:bg-stone-950">
        <div class="mx-auto flex max-w-7xl flex-col items-center gap-3 px-4 text-center">
            <x-logo :size="52" />
            <div class="font-display uppercase">{{ $store['name'] }}</div>
            <p class="text-xs text-stone-500">{{ $store['footerText'] }}</p>
            <p class="text-[11px] text-stone-400">© {{ date('Y') }} {{ $store['name'] }} · <a href="{{ route('admin.dashboard') }}" class="hover:underline">Administrar</a></p>
        </div>
    </footer>

    {{-- ===================== Detalle del producto ===================== --}}
 @if ($p = $this->opened)
        @php($imgs = array_map('img_url', $p->images ?: ['']))
        <div wire:key="modal-{{ $p->id }}" x-data="{ i: 0, n: {{ count($imgs) }} }" x-init="document.body.style.overflow = 'hidden'"
             x-on:keydown.escape.window="document.body.style.overflow = ''; $wire.close()"
             class="fixed inset-0 z-50 flex items-end justify-center bg-black/60 p-0 backdrop-blur-sm sm:items-center sm:p-4"
             @click.self="document.body.style.overflow = ''; $wire.close()">
            <div class="animate-pop relative max-h-[92vh] w-full max-w-4xl overflow-y-auto rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl dark:bg-stone-900">
                <button @click="document.body.style.overflow = ''; $wire.close()" class="absolute right-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-white text-stone-900 shadow-lg" aria-label="Cerrar"><x-lucide-x class="size-[18px]" /></button>
                <div class="grid md:grid-cols-2">
                    <div>
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-stone-100 sm:aspect-square dark:bg-stone-800">
                            @foreach ($imgs as $k => $src)
                                @if ($src)
                                    <img x-show="i === {{ $k }}" src="{{ $src }}" alt="{{ $p->name }}" class="h-full w-full object-contain p-2 sm:p-3" @if ($k) x-cloak @endif>
                                @endif
                            @endforeach
                            <x-store.badges :p="$p" :gallery="false" />
                            @if (count($imgs) > 1)
                                <button @click="i = (i - 1 + n) % n" class="absolute left-3 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-stone-900 shadow" aria-label="Anterior"><x-lucide-chevron-left class="size-[18px]" /></button>
                                <button @click="i = (i + 1) % n" class="absolute right-3 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-stone-900 shadow" aria-label="Siguiente"><x-lucide-chevron-right class="size-[18px]" /></button>
                            @endif
                        </div>
                        @if (count($imgs) > 1)
                            <div class="no-scrollbar flex gap-2 overflow-x-auto p-3">
                                @foreach ($imgs as $k => $src)
                                    <button @click="i = {{ $k }}" :class="i === {{ $k }} ? 'border-brand' : 'border-transparent opacity-70'" class="aspect-square h-16 w-16 shrink-0 overflow-hidden rounded-lg border-2 bg-stone-100 dark:bg-stone-800">
                                        <img src="{{ $src }}" alt="" class="h-full w-full object-contain p-0.5">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col p-6">
                        <div class="text-[11px] font-bold uppercase tracking-widest text-stone-500">
                            {{ collect([$p->brand, $catName[$p->category_id] ?? null, $p->model])->filter()->join(' · ') }}
                        </div>
                        <h2 class="mt-2 text-2xl font-black uppercase leading-tight">{{ $p->name }}</h2>
                        <div class="mt-1 text-xs text-stone-500">SKU: {{ $p->sku }}{{ $p->gender ? ' · '.(genders()[$p->gender] ?? $p->gender) : '' }}</div>
                        @if ($p->notes)
                            <div class="mt-2 text-sm italic text-stone-500">{{ $p->notes }}</div>
                        @endif
                        <div class="mt-4 flex items-end justify-between">
                            @if (! $p->hasVariants())
                                <x-store.price :p="$p" big />
                            @else
                                <span class="text-sm font-semibold">Elige tu presentación:</span>
                            @endif
                            <x-store.stock :p="$p" />
                        </div>
                        <div class="mt-4"><x-store.add-area :p="$p" full /></div>
                        @if ($p->description)
                            <p class="mt-5 whitespace-pre-line text-sm leading-relaxed text-stone-600 dark:text-stone-300">{{ $p->description }}</p>
                        @endif
                        <div class="mt-6 grid grid-cols-2 gap-2 text-xs">
                            <div class="flex items-center gap-2 rounded-xl bg-stone-100 p-3 dark:bg-stone-800"><x-lucide-truck class="size-4" /> Envíos a todo el país</div>
                            <div class="flex items-center gap-2 rounded-xl bg-stone-100 p-3 dark:bg-stone-800"><x-lucide-shield-check class="size-4" /> Originales garantizados</div>
                        </div>
                        @if ($store['whatsapp'])
                            <a href="{{ wa_link($store['whatsapp'], "Hola, me interesa: {$p->name} (SKU {$p->sku})") }}" target="_blank" rel="noreferrer" class="btn mt-3 bg-emerald-500 text-white hover:bg-emerald-600">
                                <x-icons.whatsapp class="size-4" /> Consultar por WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <livewire:cart />

    <x-store.extras :banners="$banners" :raffle="$raffle" :raffle-on="$raffleOn" :store="$store" />
</div>

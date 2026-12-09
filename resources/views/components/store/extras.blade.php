@props(['banners', 'raffle', 'raffleOn', 'store'])
{{-- Elementos solo de cliente (Alpine): no se vuelven a renderizar con Livewire --}}
<div wire:ignore x-data="{ raffleOpen: false, toastHidden: false, toast: '', toastTimer: null }"
     @toast.window="toast = $event.detail?.message ?? $event.detail; clearTimeout(toastTimer); toastTimer = setTimeout(() => toast = '', 1800)">

    {{-- Popup de banners promocionales --}}
    @if (count($banners))
        <div x-data="promoPopup(@js($banners))">
            <template x-teleport="body">
                <div x-show="open" x-cloak x-transition.opacity @click.self="close()" @keydown.escape.window="close()"
                     class="fixed inset-0 z-50 grid place-items-center bg-black/70 p-4 backdrop-blur-sm">
                    <div class="animate-pop relative w-full max-w-md">
                        <template x-if="banners.length > 1">
                            <div class="absolute -top-5 left-0 right-0 flex gap-2">
                                <template x-for="(b, k) in banners" :key="k + '-' + i">
                                    <div class="h-1 flex-1 overflow-hidden rounded-full bg-white/30">
                                        <div class="h-full bg-white" :style="k === i ? `width:0;animation:grow ${SLIDE_MS}ms linear forwards` : `width:${k < i ? '100%' : '0%'}`"></div>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <a :href="banners[i].link || null" @click="if (!banners[i].link) $event.preventDefault(); else close()">
                            <img :src="banners[i].src" alt="Promoción" class="max-h-[80vh] w-full rounded-2xl object-contain shadow-2xl">
                        </a>
                        <button @click="close()" class="absolute -right-2 -top-2 grid h-10 w-10 place-items-center rounded-full bg-white text-stone-900 shadow-lg" aria-label="Cerrar"><x-lucide-x class="size-5" /></button>
                        <template x-if="banners.length > 1">
                            <div>
                                <button @click="go(-1)" class="absolute left-3 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-stone-900 shadow" aria-label="Anterior"><x-lucide-chevron-left class="size-6" /></button>
                                <button @click="go(1)" class="absolute right-3 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-stone-900 shadow" aria-label="Siguiente"><x-lucide-chevron-right class="size-6" /></button>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    @endif

    {{-- Sorteo: modal --}}
    @if ($raffle['active'])
        <x-modal show="raffleOpen" close="raffleOpen = false" :title="$raffle['title'] ?: 'Sorteo'" size="max-w-lg">
            <div class="space-y-4 p-5">
                <div class="flex items-center gap-3 rounded-2xl bg-gradient-to-br from-brand to-stone-900 p-4 text-white">
                    <x-lucide-gift class="size-9" />
                    <div>
                        <div class="text-xs uppercase tracking-widest opacity-80">Premio</div>
                        <div class="text-lg font-black">{{ $raffle['prize'] }}</div>
                    </div>
                </div>
                <x-store.countdown :target="$raffle['endDate']" big />
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-xl bg-stone-100 p-3 dark:bg-stone-800"><x-lucide-ticket class="mb-1 size-4" />1 cupón por cada <b>{{ money($raffle['ticketAmount']) }}</b> de compra</div>
                    <div class="rounded-xl bg-stone-100 p-3 dark:bg-stone-800"><x-lucide-users class="mb-1 size-4" /><b>{{ (int) $raffle['participants'] }}</b> participantes</div>
                </div>
                @if ($raffle['collageUrl'])
                    <img src="{{ img_url($raffle['collageUrl']) }}" alt="Participantes" class="w-full rounded-xl">
                @endif
                @if ($raffle['terms'])
                    <p class="whitespace-pre-line text-xs text-stone-500">{{ $raffle['terms'] }}</p>
                @endif
            </div>
        </x-modal>
    @endif

    {{-- Sorteo: aviso con cuenta regresiva --}}
    @if ($raffleOn)
        <div x-show="!toastHidden" class="animate-pop fixed bottom-4 left-4 z-40 hidden w-[290px] rounded-2xl border border-red-200 bg-white p-3 shadow-2xl sm:block dark:border-red-900/60 dark:bg-stone-900">
            <button @click="toastHidden = true" class="absolute right-2 top-2 text-stone-400 hover:text-stone-700" aria-label="Ocultar"><x-lucide-x class="size-[15px]" /></button>
            <div class="mb-2 flex items-center gap-2.5">
                <div class="grid h-9 w-9 place-items-center rounded-xl bg-red-600 text-white"><x-lucide-clock class="size-[17px]" /></div>
                <div>
                    <div class="text-[10px] font-black uppercase tracking-wider text-red-600">Cuenta regresiva del sorteo</div>
                    <div class="text-sm font-bold">{{ $raffle['prize'] }}</div>
                </div>
            </div>
            <x-store.countdown :target="$raffle['endDate']" />
            <div class="mt-2 flex justify-between text-[11px] font-semibold">
                <span class="flex items-center gap-1 text-stone-500"><x-lucide-users class="size-3" /> {{ (int) $raffle['participants'] }} participantes</span>
                <button @click="raffleOpen = true" class="flex items-center gap-1 text-red-600"><x-lucide-ticket class="size-3" /> Ver sorteo ›</button>
            </div>
        </div>
    @endif

    {{-- Botones flotantes --}}
    <div class="fixed bottom-4 right-4 z-40 flex flex-col items-center gap-3">
        @if ($raffle['active'])
            <button @click="raffleOpen = true" class="relative grid h-14 w-14 place-items-center rounded-full bg-emerald-600 text-white shadow-xl ring-4 ring-white/70 dark:ring-stone-900" aria-label="Sorteo">
                <x-lucide-ticket class="size-[22px]" />
                @if ((int) $raffle['participants'] > 0)
                    <span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-amber-400 px-1 text-[10px] font-black text-stone-900">{{ (int) $raffle['participants'] }}</span>
                @endif
            </button>
        @endif
        <button @click="$dispatch('open-cart')" class="relative grid h-14 w-14 place-items-center rounded-full bg-stone-900 text-white shadow-xl ring-4 ring-white/70 dark:bg-white dark:text-stone-900 dark:ring-stone-900" aria-label="Carrito">
            <x-lucide-shopping-cart class="size-[22px]" />
            <span x-show="$store.cart.count > 0" x-cloak x-text="$store.cart.count" class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-brand px-1 text-[10px] font-black text-brand-ink"></span>
        </button>
        @if ($store['whatsapp'])
            <a href="{{ wa_link($store['whatsapp'], "Hola {$store['name']}, quiero más información.") }}" target="_blank" rel="noreferrer"
               class="grid h-14 w-14 place-items-center rounded-full bg-emerald-500 text-white shadow-xl ring-4 ring-white/70 dark:ring-stone-900" aria-label="WhatsApp">
                <x-icons.whatsapp class="size-[26px]" />
            </a>
        @endif
    </div>

    {{-- Aviso al añadir --}}
    <div x-show="toast" x-cloak x-transition class="fixed left-1/2 top-24 z-50 -translate-x-1/2 rounded-full bg-stone-900 px-4 py-2 text-sm font-semibold text-white shadow-xl dark:bg-white dark:text-stone-900">
        ✓ <span x-text="toast"></span>
    </div>
</div>

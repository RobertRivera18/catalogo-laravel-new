<div x-data="{ open: false, sending: false }"
     @open-cart.window="open = true"
     @cart-updated.window="$store.cart.count = $event.detail.count"
     @keydown.escape.window="open = false">
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex justify-end bg-black/50 backdrop-blur-sm" @click.self="open = false">
        <aside class="animate-slidein flex h-full w-full max-w-md flex-col bg-white shadow-2xl dark:bg-stone-900">
            <div class="flex items-center justify-between border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                <h2 class="flex items-center gap-2 font-display text-lg uppercase"><x-lucide-shopping-bag class="size-[18px]" /> Mi bolsa</h2>
                <button @click="open = false" class="grid h-9 w-9 place-items-center rounded-full hover:bg-stone-100 dark:hover:bg-stone-800" aria-label="Cerrar"><x-lucide-x class="size-[18px]" /></button>
            </div>

            <div class="flex-1 overflow-y-auto p-5">
                @if (! count($items))
                    <div class="grid h-full place-items-center text-center text-stone-500">
                        <div>
                            <x-lucide-shopping-bag class="mx-auto mb-3 size-10 opacity-40" />
                            <p class="font-semibold">Tu bolsa está vacía</p>
                            <p class="text-sm">Añade productos del catálogo.</p>
                        </div>
                    </div>
                @else
                    <ul class="space-y-3">
                        @foreach ($items as $i)
                            <li wire:key="line-{{ $i['key'] }}" class="flex gap-3 rounded-2xl border border-stone-200 p-2.5 dark:border-stone-800">
                                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-stone-100 dark:bg-stone-800">
                                    @if ($i['image'])
                                        <img src="{{ $i['image'] }}" alt="" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-[10px] font-bold uppercase tracking-widest text-stone-500">{{ $i['brand'] }}{{ $i['variant'] ? ' · '.$i['variant'] : '' }}</div>
                                    <div class="truncate text-sm font-bold">{{ $i['name'] }}</div>
                                    <div class="mt-1.5 flex items-center justify-between">
                                        <div class="flex items-center rounded-lg border border-stone-200 dark:border-stone-700">
                                            <button wire:click="setQty(@js($i['key']), {{ $i['qty'] - 1 }})" class="grid h-7 w-7 place-items-center" aria-label="Menos"><x-lucide-minus class="size-[13px]" /></button>
                                            <span class="w-6 text-center text-sm font-bold">{{ $i['qty'] }}</span>
                                            <button wire:click="setQty(@js($i['key']), {{ $i['qty'] + 1 }})" @disabled($i['qty'] >= ($i['max'] ?: 99)) class="grid h-7 w-7 place-items-center disabled:opacity-30" aria-label="Más"><x-lucide-plus class="size-[13px]" /></button>
                                        </div>
                                        <span class="font-black">{{ money($i['price'] * $i['qty']) }}</span>
                                    </div>
                                </div>
                                <button wire:click="remove(@js($i['key']))" class="self-start p-1 text-stone-400 hover:text-red-600" aria-label="Quitar"><x-lucide-trash-2 class="size-[15px]" /></button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-6 space-y-2.5">
                        <div class="text-xs font-bold uppercase tracking-widest text-stone-500">Datos para el envío</div>
                        <input wire:model="customer.name" placeholder="Nombre y apellido *" class="input">
                        @error('customer.name') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                        <div class="grid grid-cols-2 gap-2.5">
                            <input wire:model="customer.city" placeholder="Ciudad *" class="input">
                            <input wire:model="customer.phone" placeholder="Teléfono" inputmode="tel" class="input">
                        </div>
                        @error('customer.city') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                        <textarea wire:model="customer.notes" placeholder="Dirección o notas (opcional)" rows="2" class="input"></textarea>
                    </div>
                @endif
            </div>

            @if (count($items))
                <div class="border-t border-stone-200 p-5 dark:border-stone-800">
                    @if ($coupons > 0)
                        <div class="mb-3 flex items-center gap-2 rounded-xl bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300">
                            <x-lucide-ticket class="size-[15px]" /> Este pedido te da {{ $coupons }} {{ $coupons === 1 ? 'cupón' : 'cupones' }} para el sorteo
                        </div>
                    @endif
                    <div class="mb-3 flex items-center justify-between">
                        <span class="text-sm font-semibold text-stone-500">Total</span>
                        <span class="text-2xl font-black">{{ money($total) }}</span>
                    </div>
                    {{-- La pestaña se abre antes de esperar al servidor para que el navegador no la bloquee --}}
                    <button :disabled="sending || !$wire.customer.name?.trim() || !$wire.customer.city?.trim()"
                            @click="sending = true; const win = window.open('', '_blank');
                                    $wire.checkout().then(url => {
                                        sending = false;
                                        if (!url) { win && win.close(); return }
                                        if (win) win.location.href = url; else window.location.href = url;
                                        open = false;
                                    }).catch(() => { sending = false; win && win.close() })"
                            class="btn w-full bg-emerald-500 py-3.5 text-white hover:bg-emerald-600">
                        <x-icons.whatsapp class="size-[18px]" /> <span x-text="sending ? 'Enviando…' : 'Enviar pedido por WhatsApp'">Enviar pedido por WhatsApp</span>
                    </button>
                    <p x-show="!$wire.customer.name?.trim() || !$wire.customer.city?.trim()" class="mt-2 text-center text-[11px] text-stone-500">Completa nombre y ciudad para enviar.</p>
                </div>
            @endif
        </aside>
    </div>
</div>

<div>
    <x-admin.page-header title="Pedidos" subtitle="Cada pedido enviado por WhatsApp desde la tienda queda registrado aquí." />
    <div class="no-scrollbar mb-4 flex gap-2 overflow-x-auto">
        <button wire:click="$set('status', '')" @class(['btn shrink-0 py-1.5 text-xs', 'btn-dark' => ! $status, 'btn-ghost' => $status])>Todos ({{ $all }})</button>
        @foreach (\App\Models\Order::STATUS as $k => $v)
            <button wire:click="$set('status', '{{ $k }}')" @class(['btn shrink-0 py-1.5 text-xs', 'btn-dark' => $status === $k, 'btn-ghost' => $status !== $k])>{{ $v['label'] }} ({{ $counts[$k] ?? 0 }})</button>
        @endforeach
    </div>

    @if ($list->isEmpty())
        <x-admin.empty>No hay pedidos.</x-admin.empty>
    @else
        <div class="space-y-2">
            @foreach ($list as $o)
                @php($coupons = $ticket > 0 ? (int) floor($o->total / $ticket) : 0)
                @php($st = \App\Models\Order::STATUS[$o->status])
                <div wire:key="o-{{ $o->id }}" class="card overflow-hidden">
                    <button wire:click="$set('open', {{ $open === $o->id ? 'null' : $o->id }})" class="flex w-full flex-wrap items-center gap-3 px-4 py-3 text-left">
                        <span class="font-mono text-xs text-stone-400">#{{ $o->code }}</span>
                        <span class="font-semibold">{{ $o->customer_name }}</span>
                        <span class="text-sm text-stone-500">{{ $o->customer_city }}</span>
                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $st['cls'] }}">{{ $st['label'] }}</span>
                        <span class="ml-auto text-xs text-stone-500">{{ $o->created_at->translatedFormat('d M Y, H:i') }}</span>
                        <span class="font-black">{{ money($o->total) }}</span>
                        <x-lucide-chevron-down @class(['size-4 transition', 'rotate-180' => $open === $o->id]) />
                    </button>
                    @if ($open === $o->id)
                        <div class="border-t border-stone-100 p-4 dark:border-stone-800">
                            <table class="w-full text-sm">
                                <tbody>
                                    @foreach ($o->items as $it)
                                        <tr class="border-b border-stone-100 last:border-0 dark:border-stone-800">
                                            <td class="py-1.5">{{ $it['qty'] }} ×</td>
                                            <td class="py-1.5">{{ $it['name'] }}{{ ! empty($it['variant']) ? " ({$it['variant']})" : '' }}<div class="text-xs text-stone-500">{{ $it['brand'] }} · SKU {{ $it['sku'] }}</div></td>
                                            <td class="py-1.5 text-right">{{ money($it['price'] * $it['qty']) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                                <div class="rounded-xl bg-stone-50 p-3 dark:bg-stone-800/60">
                                    <div><b>Teléfono:</b> {{ $o->customer_phone ?: '—' }}</div>
                                    <div><b>Notas:</b> {{ $o->customer_notes ?: '—' }}</div>
                                    @if ($coupons > 0)
                                        <div class="mt-1 flex items-center gap-1 text-emerald-700 dark:text-emerald-300"><x-lucide-ticket class="size-3.5" /> {{ $coupons }} cupón(es) para el sorteo</div>
                                    @endif
                                    <div class="mt-1 text-xs text-stone-500">{{ $o->stock_applied ? 'Stock ya descontado' : 'Stock aún no descontado' }}</div>
                                </div>
                                <div class="flex flex-col gap-2">
                                    <select class="input"
                                            x-on:change="const s = $event.target.value;
                                                const deduct = {{ $o->stock_applied ? 'false' : 'true' }} && ['confirmado','enviado','entregado'].includes(s)
                                                    ? confirm('¿Descontar del inventario las unidades de este pedido?') : false;
                                                $wire.changeStatus({{ $o->id }}, s, deduct)">
                                        @foreach (\App\Models\Order::STATUS as $k => $v)
                                            <option value="{{ $k }}" @selected($o->status === $k)>{{ $v['label'] }}</option>
                                        @endforeach
                                    </select>
                                    @if ($o->customer_phone)
                                        <a href="{{ wa_link($o->customer_phone, "Hola {$o->customer_name}, te escribimos de ".store('name')." sobre tu pedido #{$o->code}.") }}" target="_blank" rel="noreferrer" class="btn bg-emerald-500 text-white hover:bg-emerald-600">
                                            <x-icons.whatsapp /> Escribir al cliente
                                        </a>
                                    @endif
                                    <button wire:click="delete({{ $o->id }})" wire:confirm="¿Eliminar este pedido del registro?" class="btn btn-ghost text-red-600"><x-lucide-trash-2 class="size-[15px]" /> Eliminar</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>

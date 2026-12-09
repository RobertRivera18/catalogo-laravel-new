<div>
    <x-admin.page-header title="Resumen" subtitle="Estado general de la tienda" />

    @php
        $kpis = [
            ['lucide-dollar-sign', 'Ventas 30 días', money($sales30), $count30.' pedidos no cancelados', ''],
            ['lucide-clipboard-list', 'Pedidos nuevos', $newOrders, 'Por confirmar', $newOrders ? 'text-blue-600' : ''],
            ['lucide-package', 'Productos activos', "$active / $total", $units.' unidades en stock', ''],
            ['lucide-boxes', 'Valor inventario', money($value), 'A precio de venta', ''],
        ];
    @endphp
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach ($kpis as [$icon, $label, $val, $sub, $tone])
            <div class="card p-5">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-stone-500"><x-dynamic-component :component="$icon" class="size-[15px]" /> {{ $label }}</div>
                <div class="mt-2 text-2xl font-black {{ $tone }}">{{ $val }}</div>
                <div class="mt-0.5 text-xs text-stone-500">{{ $sub }}</div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        {{-- Gráfico de barras (SVG + Alpine para el tooltip) --}}
        @php($maxDay = max(1, max(array_column($days, 'total'))))
        <div class="card p-5 lg:col-span-2" x-data="{ tip: null }">
            <div class="mb-4 flex items-center justify-between text-sm font-bold">
                <span>Ventas por día (últimos 30 días)</span>
                <span x-show="tip" x-cloak x-text="tip" class="rounded-lg bg-stone-900 px-2 py-1 text-xs font-semibold text-white dark:bg-white dark:text-stone-900"></span>
            </div>
            <div class="flex h-64 gap-3">
                <div class="flex flex-col justify-between pb-5 text-right text-[10px] text-stone-400">
                    @foreach ([1, 0.75, 0.5, 0.25, 0] as $f)
                        <span>{{ number_format($maxDay * $f, 0) }}</span>
                    @endforeach
                </div>
                <div class="flex flex-1 flex-col">
                    <div class="relative flex flex-1 items-end gap-[3px] border-b border-stone-200 dark:border-stone-800">
                        @foreach ([0.25, 0.5, 0.75, 1] as $f)
                            <div class="pointer-events-none absolute inset-x-0 border-t border-stone-100 dark:border-stone-800/60" style="bottom: {{ $f * 100 }}%"></div>
                        @endforeach
                        @foreach ($days as $d)
                            <div class="group relative flex h-full flex-1 items-end"
                                 @mouseenter="tip = @js($d['label'].': '.money($d['total']))" @mouseleave="tip = null">
                                <div class="w-full rounded-t-md bg-brand transition group-hover:brightness-125" style="height: {{ $d['total'] > 0 ? max(2, $d['total'] / $maxDay * 100) : 0 }}%"></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex gap-[3px] pt-1.5 text-[10px] text-stone-400">
                        @foreach ($days as $i => $d)
                            <span class="flex-1 overflow-visible whitespace-nowrap text-center">{{ $i % 5 === 0 ? $d['label'] : '' }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="card p-5">
            <div class="mb-3 flex items-center justify-between">
                <span class="flex items-center gap-2 text-sm font-bold"><x-lucide-triangle-alert class="size-[15px] text-amber-500" /> Stock bajo</span>
                <a href="{{ route('admin.products') }}" wire:navigate class="text-xs text-brand hover:underline">Ver todos</a>
            </div>
            @if ($low->isEmpty())
                <p class="text-sm text-stone-500">Todo en orden.</p>
            @else
                <ul class="divide-y divide-stone-100 dark:divide-stone-800">
                    @foreach ($low as $p)
                        <li class="flex items-center justify-between py-2 text-sm">
                            <span class="truncate pr-2">{{ $p->name }}</span>
                            <span @class(['shrink-0 rounded-full px-2 py-0.5 text-xs font-bold', 'bg-red-100 text-red-700' => $p->stock <= 0, 'bg-amber-100 text-amber-700' => $p->stock > 0])>{{ $p->stock <= 0 ? 'Agotado' : $p->stock }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
            @if ($pendingReviews)
                <a href="{{ route('admin.reviews') }}" wire:navigate class="mt-4 flex items-center gap-2 rounded-xl bg-amber-50 p-3 text-xs font-semibold text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">
                    <x-lucide-star class="size-3.5" /> {{ $pendingReviews }} reseña(s) esperando aprobación
                </a>
            @endif
        </div>
    </div>

    <div class="card mt-4 overflow-hidden">
        <div class="flex items-center justify-between p-5 pb-3">
            <span class="text-sm font-bold">Pedidos recientes</span>
            <a href="{{ route('admin.orders') }}" wire:navigate class="text-xs text-brand hover:underline">Ver pedidos</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <tbody>
                    @forelse ($recent as $o)
                        <tr class="border-t border-stone-100 dark:border-stone-800">
                            <td class="px-5 py-2.5 font-medium">{{ $o->customer_name }}</td>
                            <td class="px-2 py-2.5 text-stone-500">{{ $o->customer_city }}</td>
                            <td class="px-2 py-2.5 text-stone-500">{{ $o->created_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-2 py-2.5"><span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ \App\Models\Order::STATUS[$o->status]['cls'] }}">{{ \App\Models\Order::STATUS[$o->status]['label'] }}</span></td>
                            <td class="px-5 py-2.5 text-right font-bold">{{ money($o->total) }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-5 py-6 text-center text-stone-500">Aún no hay pedidos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

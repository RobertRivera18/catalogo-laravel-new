<!DOCTYPE html>
<html lang="es" x-data="{ dark: $persist(false).as('tienda_dark') }" :class="{ 'dark': dark }">
<head>
    @include('partials.head', ['title' => ($title ?? 'Administración').' · '.store('name')])
</head>
<body class="min-h-screen font-sans">
@php
    $nav = [
        ['admin.dashboard', 'lucide-layout-dashboard', 'Resumen'],
        ['admin.products', 'lucide-package', 'Productos'],
        ['admin.categories', 'lucide-folder-tree', 'Categorías'],
        ['admin.orders', 'lucide-clipboard-list', 'Pedidos'],
        ['admin.reviews', 'lucide-star', 'Reseñas'],
        ['admin.promotions', 'lucide-megaphone', 'Banners y sorteo'],
        ['admin.settings', 'lucide-settings', 'Ajustes de la tienda'],
    ];
@endphp
<div class="min-h-screen bg-stone-100 dark:bg-stone-950"
     x-data="{ menu: false, notice: '', noticeTimer: null }"
     @notify.window="notice = $event.detail?.message ?? $event.detail; clearTimeout(noticeTimer); noticeTimer = setTimeout(() => notice = '', 3500)">
    <aside :class="menu ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-stone-200 bg-white p-4 transition-transform lg:translate-x-0! dark:border-stone-800 dark:bg-stone-900">
        <div class="mb-6 flex items-center gap-3 px-1">
            <x-logo :size="40" />
            <div class="min-w-0">
                <div class="truncate text-sm font-black uppercase">{{ store('name') }}</div>
                <div class="text-[11px] text-stone-500">Administración</div>
            </div>
            <button class="ml-auto lg:hidden" @click="menu = false" aria-label="Cerrar menú"><x-lucide-x class="size-[18px]" /></button>
        </div>
        <nav class="flex flex-col gap-1">
            @foreach ($nav as [$route, $icon, $label])
                <a href="{{ route($route) }}" wire:navigate
                   @class(['flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                           'bg-brand text-brand-ink' => request()->routeIs($route),
                           'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' => ! request()->routeIs($route)])>
                    <x-dynamic-component :component="$icon" class="size-[17px]" /> {{ $label }}
                </a>
            @endforeach
        </nav>
        <div class="mt-auto space-y-1 border-t border-stone-200 pt-3 dark:border-stone-800">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800"><x-lucide-external-link class="size-4" /> Ver tienda</a>
            <button @click="dark = !dark" class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800">
                <x-lucide-sun x-show="dark" class="size-4" /><x-lucide-moon x-show="!dark" class="size-4" />
                <span x-text="dark ? 'Modo claro' : 'Modo oscuro'">Modo oscuro</span>
            </button>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-950/40"><x-lucide-log-out class="size-4" /> Cerrar sesión</button>
            </form>
            <div class="truncate px-3 pt-1 text-[11px] text-stone-400">{{ auth()->user()?->email }}</div>
        </div>
    </aside>
    <div x-show="menu" x-cloak class="fixed inset-0 z-30 bg-black/40 lg:hidden" @click="menu = false"></div>

    <div class="lg:pl-64">
        <div class="sticky top-0 z-20 flex items-center gap-3 border-b border-stone-200 bg-white/90 px-4 py-3 backdrop-blur lg:hidden dark:border-stone-800 dark:bg-stone-900/90">
            <button @click="menu = true" aria-label="Abrir menú"><x-lucide-menu class="size-6" /></button>
            <span class="font-bold">Administración</span>
        </div>
        <main class="mx-auto max-w-6xl p-4 sm:p-6 lg:p-8">
            {{ $slot }}
        </main>
    </div>

    <div x-show="notice" x-cloak x-transition class="fixed bottom-5 left-1/2 z-[60] max-w-md -translate-x-1/2 rounded-2xl bg-stone-900 px-5 py-3 text-sm font-semibold text-white shadow-2xl dark:bg-white dark:text-stone-900">
        <span x-text="notice"></span>
    </div>
</div>
@livewireScripts
</body>
</html>

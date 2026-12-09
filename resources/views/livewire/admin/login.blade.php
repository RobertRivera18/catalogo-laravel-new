<div class="grid min-h-screen place-items-center bg-stone-100 p-4 dark:bg-stone-950">
    <form wire:submit="login" class="card w-full max-w-sm p-7">
        <div class="mb-6 flex items-center gap-3">
            <x-logo />
            <div>
                <div class="font-display uppercase">{{ store('name') }}</div>
                <div class="text-xs text-stone-500">Panel de administración</div>
            </div>
        </div>
        @if (app()->isLocal())
            <div class="mb-4 rounded-xl bg-amber-100 p-3 text-xs text-amber-800">Usuario de ejemplo: <b>admin@demo.com</b> / <b>admin123</b></div>
        @endif
        <label class="label">Correo</label>
        <input class="input mb-3" type="email" wire:model="email" autocomplete="username" required>
        <label class="label">Contraseña</label>
        <input class="input mb-3" type="password" wire:model="password" autocomplete="current-password" required>
        <label class="mb-4 flex items-center gap-2 text-sm text-stone-600 dark:text-stone-300"><input type="checkbox" wire:model="remember" class="accent-[var(--brand)]"> Mantener sesión iniciada</label>
        @error('email')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror
        <button class="btn btn-brand w-full py-3" wire:loading.attr="disabled">
            <span wire:loading.remove>Ingresar</span><span wire:loading>Ingresando…</span>
        </button>
        <a href="{{ route('home') }}" class="mt-4 block text-center text-xs text-stone-500 hover:underline">← Volver a la tienda</a>
    </form>
</div>

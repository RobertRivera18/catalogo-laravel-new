<!DOCTYPE html>
<html lang="es" x-data="{ dark: $persist(false).as('tienda_dark') }" :class="{ 'dark': dark }"
      data-cart-count="{{ collect(session('cart', []))->sum('qty') }}">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen font-sans">
    {{ $slot }}
    @livewireScripts
</body>
</html>

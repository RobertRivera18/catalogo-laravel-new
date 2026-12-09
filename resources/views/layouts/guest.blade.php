<!DOCTYPE html>
<html lang="es" x-data="{ dark: $persist(false).as('tienda_dark') }" :class="{ 'dark': dark }">
<head>
    @include('partials.head', ['title' => 'Administración - '.store('name')])
</head>
<body class="min-h-screen font-sans">
    {{ $slot }}
    @livewireScripts
</body>
</html>

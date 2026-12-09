@php($s = store())
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Catálogo Oficial - '.$s['name'] }}</title>
@if ($s['logoUrl'])
    <link rel="icon" href="{{ img_url($s['logoUrl']) }}">
@endif
<script>
    try { if (JSON.parse(localStorage.getItem('tienda_dark')) === true) document.documentElement.classList.add('dark') } catch (e) {}
</script>
@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>:root { --brand: {{ $s['brandColor'] ?: '#9f1d1d' }}; --brand-ink: {{ ink_for($s['brandColor']) }}; }</style>
@livewireStyles

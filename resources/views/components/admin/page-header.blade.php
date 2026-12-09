@props(['title', 'subtitle' => null])
<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-2xl font-black">{{ $title }}</h1>
        @if ($subtitle)<p class="text-sm text-stone-500">{{ $subtitle }}</p>@endif
    </div>
    <div class="flex flex-wrap gap-2">{{ $slot }}</div>
</div>

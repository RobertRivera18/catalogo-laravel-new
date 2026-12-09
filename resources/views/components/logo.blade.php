@props(['size' => 44])
@php
    $s = store();
    $initials = collect(preg_split('/\s+/', trim($s['name'])))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->join('');
@endphp
@if ($s['logoUrl'])
    <img src="{{ img_url($s['logoUrl']) }}" alt="{{ $s['name'] }}" style="width: {{ $size }}px; height: {{ $size }}px"
         class="shrink-0 rounded-xl border border-stone-200 bg-white object-contain p-1 dark:border-stone-700">
@else
    <div style="width: {{ $size }}px; height: {{ $size }}px"
         class="grid shrink-0 place-items-center rounded-xl border border-stone-200 bg-white font-display text-base text-brand uppercase dark:border-stone-700 dark:bg-stone-900">
        {{ mb_strtoupper($initials) }}
    </div>
@endif

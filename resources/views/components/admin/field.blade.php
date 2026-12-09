@props(['label' => null, 'hint' => null, 'error' => null])
<div {{ $attributes }}>
    @if ($label)<label class="label">{{ $label }}</label>@endif
    {{ $slot }}
    @if ($hint)<p class="mt-1 text-[11px] text-stone-500">{{ $hint }}</p>@endif
    @if ($error)
        @error($error)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    @endif
</div>

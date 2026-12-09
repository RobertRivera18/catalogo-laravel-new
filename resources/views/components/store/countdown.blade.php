@props(['target', 'big' => false])
<div x-data="countdown(@js($target))" class="grid grid-cols-4 gap-1.5">
    @foreach (['d' => 'Días', 'h' => 'Hrs', 'm' => 'Min', 's' => 'Seg'] as $k => $l)
        <div @class(['rounded-lg border border-red-200 bg-red-50 text-center dark:border-red-900/60 dark:bg-red-950/40', 'py-3' => $big, 'py-1' => ! $big])>
            <div @class(['font-black tabular-nums', 'text-3xl' => $big, 'text-base' => ! $big]) x-text="pad({{ $k }})">00</div>
            <div class="text-[9px] font-bold uppercase tracking-wider text-stone-500">{{ $l }}</div>
        </div>
    @endforeach
</div>

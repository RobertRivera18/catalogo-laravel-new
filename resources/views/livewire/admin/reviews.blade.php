<div>
    <x-admin.page-header title="Reseñas" subtitle="Las reseñas nuevas no se publican hasta que las apruebes." />
    <div class="mb-4 flex gap-2">
        @foreach ([['pendientes', 'Pendientes', $pending], ['publicadas', 'Publicadas', $published]] as [$k, $l, $n])
            <button wire:click="$set('tab', '{{ $k }}')" @class(['btn py-1.5 text-xs', 'btn-dark' => $tab === $k, 'btn-ghost' => $tab !== $k])>{{ $l }} ({{ $n }})</button>
        @endforeach
    </div>
    @if ($list->isEmpty())
        <x-admin.empty>No hay reseñas {{ $tab }}.</x-admin.empty>
    @else
        <div class="grid gap-3 md:grid-cols-2">
            @foreach ($list as $r)
                <div wire:key="rv-{{ $r->id }}" class="card p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="font-semibold">{{ $r->name }} <span class="font-normal text-stone-500">· {{ $r->city }}</span></div>
                            <div class="text-xs text-stone-500">{{ $r->created_at->translatedFormat('d M Y, H:i') }}</div>
                        </div>
                        <x-stars :value="$r->rating" />
                    </div>
                    <p class="mt-2 text-sm">{{ $r->comment }}</p>
                    @if (count($r->photos ?? []))
                        <div class="mt-2 flex gap-2">
                            @foreach ($r->photos as $s)
                                <a href="{{ img_url($s) }}" target="_blank"><img src="{{ img_url($s) }}" alt="" class="h-16 w-16 rounded-lg object-cover"></a>
                            @endforeach
                        </div>
                    @endif
                    <div class="mt-3 flex gap-2">
                        @if ($r->approved)
                            <button wire:click="setApproved({{ $r->id }}, false)" class="btn btn-ghost py-1.5 text-xs"><x-lucide-eye-off class="size-3.5" /> Ocultar</button>
                        @else
                            <button wire:click="setApproved({{ $r->id }}, true)" class="btn bg-emerald-600 py-1.5 text-xs text-white"><x-lucide-check class="size-3.5" /> Aprobar</button>
                        @endif
                        <button wire:click="delete({{ $r->id }})" wire:confirm="¿Eliminar esta reseña?" class="btn btn-ghost py-1.5 text-xs text-red-600"><x-lucide-trash-2 class="size-3.5" /> Eliminar</button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

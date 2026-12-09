<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesImages;
use App\Models\Banner;
use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Banners y sorteo')]
class Promotions extends Component
{
    use HandlesImages, WithFileUploads;

    public array $r = [];

    public function mount(): void
    {
        $this->r = Setting::get('raffle');
    }

    protected function imageFolder(string $key): string
    {
        return $key === 'collageUrl' ? 'sorteo' : 'banners';
    }

    // Claves: "banner_{id}" para cada banner y "collageUrl" para el sorteo
    protected function getImages(string $key): array
    {
        if ($key === 'collageUrl') {
            return array_filter([$this->r['collageUrl'] ?? '']);
        }
        $b = Banner::find((int) str_replace('banner_', '', $key));

        return array_filter([$b?->image_url]);
    }

    protected function setImages(string $key, array $list): void
    {
        $value = $list ? end($list) : '';
        if ($key === 'collageUrl') {
            $this->r['collageUrl'] = $value;

            return;
        }
        Banner::whereKey((int) str_replace('banner_', '', $key))->update(['image_url' => $value]);
    }

    public function addBanner(): void
    {
        Banner::create(['image_url' => '', 'link' => '', 'active' => false, 'order' => Banner::count() + 1]);
    }

    public function patchBanner(int $id, string $field, $value): void
    {
        $value = match ($field) {
            'link' => trim((string) $value),
            'order' => (int) $value,
            'active' => (bool) $value,
            default => null,
        };
        if ($value !== null) {
            Banner::whereKey($id)->update([$field => $value]);
        }
    }

    public function deleteBanner(int $id): void
    {
        Banner::whereKey($id)->delete();
    }

    public function saveRaffle(): void
    {
        $this->validate([
            'r.title' => 'nullable|string|max:120',
            'r.prize' => 'nullable|string|max:160',
            'r.endDate' => 'nullable|date',
            'r.ticketAmount' => 'nullable|numeric|min:0',
            'r.participants' => 'nullable|integer|min:0',
        ]);
        Setting::put('raffle', [
            ...$this->r,
            'active' => (bool) $this->r['active'],
            'ticketAmount' => (float) $this->r['ticketAmount'],
            'participants' => (int) $this->r['participants'],
        ]);
        $this->dispatch('notify', message: 'Sorteo guardado ✓');
    }

    public function render()
    {
        return view('livewire.admin.promotions', ['banners' => Banner::orderBy('order')->orderBy('id')->get()]);
    }
}

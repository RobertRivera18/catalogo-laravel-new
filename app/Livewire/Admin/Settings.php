<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesImages;
use App\Models\Setting;
use Database\Seeders\DemoSeeder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Ajustes de la tienda')]
class Settings extends Component
{
    use HandlesImages, WithFileUploads;

    public const CURRENCIES = ['USD', 'EUR', 'COP', 'PEN', 'MXN', 'CLP'];

    public array $s = [];

    public function mount(): void
    {
        $this->s = Setting::get('store');
    }

    protected function imageFolder(string $key): string
    {
        return 'marca';
    }

    protected function getImages(string $key): array
    {
        return array_filter([$this->s[$key] ?? '']);
    }

    protected function setImages(string $key, array $list): void
    {
        if (in_array($key, ['logoUrl', 'heroImage'])) {
            $this->s[$key] = $list ? end($list) : '';
        }
    }

    public function save()
    {
        $this->validate([
            's.name' => 'required|string|max:80',
            's.brandColor' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            's.currency' => 'in:'.implode(',', self::CURRENCIES),
            's.pageSize' => 'integer|min:6|max:200',
            's.instagram' => 'nullable|url',
            's.facebook' => 'nullable|url',
            's.tiktok' => 'nullable|url',
        ], ['s.brandColor.regex' => 'Usa un color hexadecimal, ej. #9f1d1d.'], ['s.name' => 'nombre', 's.pageSize' => 'productos por página']);

        Setting::put('store', [...$this->s, 'pageSize' => (int) $this->s['pageSize'], 'snow' => (bool) $this->s['snow']]);
        session()->flash('saved', true);

        // Se recarga para aplicar el nuevo color y logo en todo el panel
        return $this->redirectRoute('admin.settings', navigate: false);
    }

    public function restoreDemo()
    {
        (new DemoSeeder)->run();

        return $this->redirectRoute('admin.settings');
    }

    public function render()
    {
        return view('livewire.admin.settings');
    }
}

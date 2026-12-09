<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesImages;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Productos')]
class Products extends Component
{
    use HandlesImages, WithFileUploads;

    public const EMPTY = [
        'name' => '', 'brand' => '', 'category_id' => '', 'model' => '', 'gender' => 'unisex', 'sku' => '',
        'price' => '', 'discount' => 0, 'stock' => 1, 'is_new' => true, 'active' => true, 'order' => 100,
        'notes' => '', 'description' => '', 'size' => '', 'images' => [], 'variants' => [],
    ];

    public string $q = '';

    public string $cat = '';

    public string $status = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = self::EMPTY;

    public bool $withVariants = false;

    protected function getImages(string $key): array
    {
        return $this->form['images'] ?? [];
    }

    protected function setImages(string $key, array $list): void
    {
        $this->form['images'] = array_values(array_slice($list, 0, 8));
    }

    public function create(): void
    {
        $this->resetErrorBag();
        $this->editingId = null;
        $this->form = self::EMPTY;
        $this->withVariants = false;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $p = Product::findOrFail($id);
        $this->editingId = $p->id;
        $this->form = array_merge(self::EMPTY, array_intersect_key($p->toArray(), self::EMPTY));
        $this->form['category_id'] = (string) ($p->category_id ?? '');
        $this->form['images'] = $p->images ?? [];
        $this->form['variants'] = $p->variants ?? [];
        foreach (['brand', 'model', 'sku', 'notes', 'description', 'size'] as $k) {
            $this->form[$k] ??= '';
        }
        $this->withVariants = $p->hasVariants();
        $this->showForm = true;
    }

    public function addVariant(): void
    {
        $this->form['variants'][] = ['label' => '', 'price' => ''];
    }

    public function removeVariant(int $i): void
    {
        array_splice($this->form['variants'], $i, 1);
    }

    public function save(): void
    {
        $f = $this->form;
        $this->validate([
            'form.name' => 'required|string|max:255',
            'form.price' => $this->withVariants ? 'nullable' : 'required|numeric|gt:0',
            'form.discount' => 'nullable|integer|between:0,90',
            'form.stock' => 'nullable|integer|min:0',
            'form.category_id' => 'nullable|exists:categories,id',
            'form.gender' => 'in:hombre,mujer,unisex',
        ], [
            'form.name.required' => 'El nombre es obligatorio.',
            'form.price.required' => 'Indica un precio mayor a 0.',
            'form.price.gt' => 'Indica un precio mayor a 0.',
        ]);

        $variants = collect($f['variants'])
            ->filter(fn ($v) => trim($v['label'] ?? '') !== '')
            ->map(fn ($v) => ['label' => Str::upper(trim($v['label'])), 'price' => (float) $v['price']])
            ->values()->all();
        if ($this->withVariants && ! collect($variants)->contains(fn ($v) => $v['price'] > 0)) {
            $this->addError('form.variants', 'Agrega al menos una presentación con precio.');

            return;
        }

        $data = [
            'name' => trim($f['name']),
            'brand' => Str::upper(trim($f['brand'] ?? '')),
            'category_id' => $f['category_id'] ?: null,
            'model' => trim($f['model'] ?? ''),
            'gender' => $f['gender'],
            'sku' => trim($f['sku'] ?? ''),
            'price' => $this->withVariants ? 0 : (float) $f['price'],
            'discount' => $this->withVariants ? 0 : min(90, max(0, (int) $f['discount'])),
            'stock' => (int) $f['stock'],
            'order' => (int) $f['order'],
            'variants' => $this->withVariants ? $variants : [],
            'size' => $f['size'] ?? '',
            'notes' => $f['notes'] ?? '',
            'description' => $f['description'] ?? '',
            'images' => array_values($f['images']),
            'is_new' => (bool) $f['is_new'],
            'active' => (bool) $f['active'],
        ];

        $this->editingId ? Product::findOrFail($this->editingId)->update($data) : Product::create($data);
        $this->showForm = false;
        $this->dispatch('notify', message: 'Producto guardado');
    }

    public function setStock(int $id, $value): void
    {
        Product::whereKey($id)->update(['stock' => max(0, (int) $value)]);
    }

    public function toggleActive(int $id): void
    {
        $p = Product::findOrFail($id);
        $p->update(['active' => ! $p->active]);
    }

    public function duplicate(int $id): void
    {
        $p = Product::findOrFail($id)->replicate();
        $p->name .= ' (copia)';
        $p->active = false;
        $p->save();
        $this->dispatch('notify', message: 'Producto duplicado (oculto)');
    }

    public function delete(int $id): void
    {
        Product::whereKey($id)->delete();
    }

    public function render()
    {
        $all = Product::with('category')->get();
        $q = Str::lower(Str::ascii($this->q));

        $list = $all
            ->filter(fn ($p) => (! $this->cat || $p->category_id == $this->cat)
                && (! $q || str_contains(Str::lower(Str::ascii("$p->name $p->brand $p->sku $p->model")), $q)))
            ->filter(fn ($p) => match ($this->status) {
                'activos' => $p->active,
                'ocultos' => ! $p->active,
                'agotados' => ! $p->hasVariants() && $p->stock <= 0,
                'ofertas' => $p->discount > 0,
                default => true,
            })
            ->sort(fn ($a, $b) => ($a->order <=> $b->order) ?: strcoll($a->name, $b->name));

        return view('livewire.admin.products', [
            'list' => $list,
            'total' => $all->count(),
            'visibleCount' => $all->where('active', true)->count(),
            'categories' => Category::ordered()->get(),
            'models' => $all->pluck('model')->filter()->unique()->sort()->values(),
            'brands' => $all->pluck('brand')->filter()->unique()->sort()->values(),
        ]);
    }
}

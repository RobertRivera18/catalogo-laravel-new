<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Categorías')]
class Categories extends Component
{
    public string $name = '';

    public ?int $editId = null;

    public array $edit = ['name' => '', 'order' => 0];

    public function add(): void
    {
        $this->validate(['name' => 'required|string|max:100'], [], ['name' => 'nombre']);
        Category::create(['name' => trim($this->name), 'order' => Category::count() + 1, 'active' => true]);
        $this->name = '';
    }

    public function startEdit(int $id): void
    {
        $c = Category::findOrFail($id);
        $this->editId = $c->id;
        $this->edit = ['name' => $c->name, 'order' => $c->order];
    }

    public function save(): void
    {
        $this->validate(['edit.name' => 'required|string|max:100', 'edit.order' => 'integer']);
        Category::findOrFail($this->editId)->update(['name' => trim($this->edit['name']), 'order' => (int) $this->edit['order']]);
        $this->editId = null;
    }

    public function toggle(int $id): void
    {
        $c = Category::findOrFail($id);
        $c->update(['active' => ! $c->active]);
    }

    public function delete(int $id): void
    {
        $c = Category::withCount('products')->findOrFail($id);
        if ($c->products_count > 0) {
            $this->dispatch('notify', message: "No se puede eliminar: hay {$c->products_count} producto(s) en «{$c->name}». Muévelos primero o desactiva la categoría.");

            return;
        }
        $c->delete();
    }

    public function render()
    {
        return view('livewire.admin.categories', ['list' => Category::withCount('products')->ordered()->get()]);
    }
}

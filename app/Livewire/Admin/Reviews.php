<?php

namespace App\Livewire\Admin;

use App\Models\Review;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Reseñas')]
class Reviews extends Component
{
    public string $tab = 'pendientes';

    public function setApproved(int $id, bool $approved): void
    {
        Review::whereKey($id)->update(['approved' => $approved]);
    }

    public function delete(int $id): void
    {
        Review::whereKey($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.reviews', [
            'list' => Review::where('approved', $this->tab === 'publicadas')->latest()->get(),
            'pending' => Review::where('approved', false)->count(),
            'published' => Review::where('approved', true)->count(),
        ]);
    }
}

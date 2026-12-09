<?php

namespace App\Livewire;

use App\Models\Review;
use App\Support\ImageStore;
use Livewire\Component;
use Livewire\WithFileUploads;

class Reviews extends Component
{
    use WithFileUploads;

    public array $form = ['name' => '', 'city' => '', 'rating' => 5, 'comment' => ''];

    public array $photos = [];

    public array $newPhotos = [];

    public bool $done = false;

    // Las fotos se acumulan hasta un máximo de 3
    public function updatedNewPhotos(): void
    {
        $this->validate(['newPhotos.*' => 'image|max:8192'], [], ['newPhotos.*' => 'foto']);
        $this->photos = array_slice([...$this->photos, ...$this->newPhotos], 0, 3);
        $this->newPhotos = [];
    }

    public function removePhoto(int $i): void
    {
        array_splice($this->photos, $i, 1);
    }

    public function setRating(int $n): void
    {
        $this->form['rating'] = max(1, min(5, $n));
    }

    public function submit(): void
    {
        $this->validate([
            'form.name' => 'required|string|max:60',
            'form.city' => 'nullable|string|max:40',
            'form.rating' => 'required|integer|between:1,5',
            'form.comment' => 'required|string|max:800',
            'photos' => 'array|max:3',
            'photos.*' => 'image|max:8192',
        ], ['form.name.required' => 'Escribe tu nombre.', 'form.comment.required' => 'Escribe tu opinión.']);

        Review::create([
            'name' => trim($this->form['name']),
            'city' => trim($this->form['city']),
            'rating' => $this->form['rating'],
            'comment' => trim($this->form['comment']),
            'photos' => array_map(fn ($f) => ImageStore::save($f, 'reviews', 1200), $this->photos),
            'approved' => false,
        ]);

        $this->reset('form', 'photos');
        $this->done = true;
    }

    public function restart(): void
    {
        $this->done = false;
    }

    public function render()
    {
        $reviews = Review::where('approved', true)->latest()->get();
        $count = $reviews->count();

        return view('livewire.reviews', [
            'reviews' => $reviews,
            'count' => $count,
            'avg' => $count ? $reviews->avg('rating') : 5,
            'pct' => fn ($n) => $count ? (int) round($reviews->where('rating', $n)->count() / $count * 100) : 0,
            'allPhotos' => $reviews->flatMap(fn ($r) => $r->photos ?? [])->map(fn ($p) => img_url($p))->values(),
            'store' => store(),
        ]);
    }
}

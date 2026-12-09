<?php

namespace App\Livewire;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Session;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.store')]
class Store extends Component
{
    public const SORTS = [
        'recomendado' => 'Recomendado',
        'nuevos' => 'Más nuevos',
        'mayor' => 'Mayor precio',
        'menor' => 'Menor precio',
        'nombre' => 'Nombre A-Z',
    ];

    public const GRID = [
        'compact' => 'grid-cols-2 min-[420px]:grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-2 sm:gap-2.5',
        'grid' => 'grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4',
        'large' => 'grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 max-w-3xl mx-auto',
        'list' => 'grid-cols-1 lg:grid-cols-2 gap-3',
    ];

    #[Url(except: '')]
    public string $q = '';

    #[Url(except: 'recomendado')]
    public string $sort = 'recomendado';

    #[Url(except: 'all')]
    public string $cat = 'all';

    #[Url(except: '')]
    public string $model = '';

    #[Url(except: '')]
    public string $gender = '';

    #[Session]
    public string $view = 'grid';

    /** Enlace directo a un producto: /?producto=ID */
    #[Url(as: 'producto', except: null)]
    public ?int $productId = null;

    public int $limit = 0;

    public function mount(): void
    {
        $this->limit = $this->pageSize();
    }

    private function pageSize(): int
    {
        return max(6, (int) store('pageSize', 24));
    }

    // Al cambiar un filtro se reinicia la paginación
    public function updated($prop): void
    {
        if (in_array($prop, ['q', 'cat', 'model', 'gender', 'sort'])) {
            $this->limit = $this->pageSize();
        }
    }

    public function setCat(string $cat): void
    {
        $this->cat = $cat;
        $this->model = '';
        $this->limit = $this->pageSize();
    }

    public function toggleGender(string $g): void
    {
        $this->gender = $this->gender === $g ? '' : $g;
        $this->limit = $this->pageSize();
    }

    public function setView(string $v): void
    {
        if (isset(self::GRID[$v])) {
            $this->view = $v;
        }
    }

    public function clearFilters(): void
    {
        $this->reset('q', 'sort', 'cat', 'model', 'gender');
        $this->limit = $this->pageSize();
    }

    public function more(): void
    {
        $this->limit += $this->pageSize();
    }

    public function showAll(): void
    {
        $this->limit = 100000;
    }

    public function open(int $id): void
    {
        $this->productId = $id;
    }

    public function close(): void
    {
        $this->productId = null;
    }

    #[Computed]
    public function categories(): Collection
    {
        return Category::active()->ordered()->get();
    }

    /** Productos activos de categorías activas (o sin categoría). */
    #[Computed]
    public function visible(): Collection
    {
        $active = $this->categories->pluck('id')->all();

        return Product::active()->get()
            ->filter(fn ($p) => ! $p->category_id || in_array($p->category_id, $active))
            ->values();
    }

    #[Computed]
    public function models(): array
    {
        $base = in_array($this->cat, ['all', 'ofertas']) ? $this->visible : $this->visible->where('category_id', (int) $this->cat);

        return $base->pluck('model')->filter()->unique()->sort(fn ($a, $b) => strcoll($a, $b))->values()->all();
    }

    private static function norm(?string $s): string
    {
        return Str::lower(Str::ascii((string) $s));
    }

    #[Computed]
    public function filtered(): Collection
    {
        $q = self::norm(trim($this->q));
        $catName = $this->categories->pluck('name', 'id');

        $list = $this->visible->filter(function (Product $p) use ($q, $catName) {
            if ($this->cat === 'ofertas' && ! ($p->discount > 0)) {
                return false;
            }
            if (! in_array($this->cat, ['all', 'ofertas']) && $p->category_id !== (int) $this->cat) {
                return false;
            }
            if ($this->model && $p->model !== $this->model) {
                return false;
            }
            if ($this->gender && $p->gender !== $this->gender) {
                return false;
            }
            if ($q !== '') {
                $hay = self::norm(implode(' ', [$p->name, $p->brand, $p->model, $p->sku, $p->notes, $catName[$p->category_id] ?? '']));
                if (! str_contains($hay, $q)) {
                    return false;
                }
            }

            return true;
        });

        $ts = fn ($p) => $p->created_at?->getTimestamp() ?? 0;
        $sorters = [
            'recomendado' => fn ($a, $b) => ((int) ! $a->inStock() <=> (int) ! $b->inStock()) ?: ($a->order <=> $b->order) ?: ($ts($b) <=> $ts($a)),
            'nuevos' => fn ($a, $b) => ((int) $b->is_new <=> (int) $a->is_new) ?: ($ts($b) <=> $ts($a)),
            'mayor' => fn ($a, $b) => $b->sortPrice() <=> $a->sortPrice(),
            'menor' => fn ($a, $b) => $a->sortPrice() <=> $b->sortPrice(),
            'nombre' => fn ($a, $b) => strcoll($a->name, $b->name),
        ];

        return $list->sort($sorters[$this->sort] ?? $sorters['recomendado'])->values();
    }

    #[Computed]
    public function opened(): ?Product
    {
        return $this->productId ? $this->visible->firstWhere('id', $this->productId) : null;
    }

    public function render()
    {
        $filtered = $this->filtered;
        $shown = $filtered->take($this->limit);
        $raffle = Setting::get('raffle');

        return view('livewire.store', [
            'store' => store(),
            'raffle' => $raffle,
            'raffleOn' => $raffle['active'] && $raffle['endDate'] && strtotime($raffle['endDate']) > time(),
            'filtered' => $filtered,
            'shown' => $shown,
            'remaining' => $filtered->count() - $shown->count(),
            'catName' => $this->categories->pluck('name', 'id'),
            'banners' => Banner::where('active', true)->whereNotNull('image_url')->where('image_url', '!=', '')
                ->orderBy('order')->get()->map(fn ($b) => ['src' => img_url($b->image_url), 'link' => $b->link])->values(),
        ])->title('Catálogo Oficial - '.store('name'));
    }
}

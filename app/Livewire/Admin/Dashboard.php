<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Resumen')]
class Dashboard extends Component
{
    public function render()
    {
        $products = Product::all();
        $simple = $products->reject->hasVariants();
        $orders = Order::latest()->get();
        $since = now()->subDays(30);
        $last30 = $orders->where('status', '!=', 'cancelado')->filter(fn ($o) => $o->created_at >= $since);

        // Ventas por día de los últimos 30 días
        $days = collect(range(29, 0))->map(fn ($i) => now()->subDays($i))->mapWithKeys(fn ($d) => [
            $d->toDateString() => ['label' => $d->translatedFormat('d M'), 'total' => 0.0],
        ])->all();
        foreach ($last30 as $o) {
            $k = $o->created_at->toDateString();
            if (isset($days[$k])) {
                $days[$k]['total'] += $o->total;
            }
        }

        return view('livewire.admin.dashboard', [
            'active' => $products->where('active', true)->count(),
            'total' => $products->count(),
            'units' => $simple->sum('stock'),
            'value' => $simple->sum(fn ($p) => $p->stock * $p->finalPrice()),
            'low' => $simple->filter(fn ($p) => $p->active && $p->stock <= 1)->sortBy('stock')->take(7),
            'newOrders' => $orders->where('status', 'nuevo')->count(),
            'sales30' => $last30->sum('total'),
            'count30' => $last30->count(),
            'pendingReviews' => Review::where('approved', false)->count(),
            'days' => array_values($days),
            'recent' => $orders->take(6),
        ]);
    }
}

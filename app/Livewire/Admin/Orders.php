<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Pedidos')]
class Orders extends Component
{
    #[Url(except: '')]
    public string $status = '';

    public ?int $open = null;

    /** Al confirmar un pedido por primera vez se puede descontar el stock de los productos simples. */
    public function changeStatus(int $id, string $next, bool $deduct = false): void
    {
        if (! isset(Order::STATUS[$next])) {
            return;
        }
        DB::transaction(function () use ($id, $next, $deduct) {
            $o = Order::lockForUpdate()->findOrFail($id);
            $data = ['status' => $next];
            if ($deduct && ! $o->stock_applied && in_array($next, ['confirmado', 'enviado', 'entregado'])) {
                foreach ($o->items as $it) {
                    if (empty($it['variant'])) {
                        $p = Product::find($it['productId']);
                        $p?->update(['stock' => max(0, $p->stock - (int) $it['qty'])]);
                    }
                }
                $data['stock_applied'] = true;
            }
            $o->update($data);
        });
    }

    public function delete(int $id): void
    {
        Order::whereKey($id)->delete();
        $this->open = null;
    }

    public function render()
    {
        $raffle = Setting::get('raffle');

        return view('livewire.admin.orders', [
            'list' => Order::when($this->status, fn ($q) => $q->where('status', $this->status))->latest()->get(),
            'counts' => Order::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'all' => Order::count(),
            'ticket' => (float) $raffle['ticketAmount'],
        ]);
    }
}

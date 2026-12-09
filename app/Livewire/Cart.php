<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Livewire\Attributes\On;
use Livewire\Component;

class Cart extends Component
{
    public array $customer = ['name' => '', 'phone' => '', 'city' => '', 'notes' => ''];

    public function mount(): void
    {
        $this->customer = array_merge($this->customer, session('customer', []));
    }

    private function items(): array
    {
        return session('cart', []);
    }

    private function save(array $items): void
    {
        session(['cart' => $items]);
        $this->dispatch('cart-updated', count: array_sum(array_column($items, 'qty')));
    }

    #[On('add-to-cart')]
    public function add(int $id, ?string $variant = null): void
    {
        $p = Product::active()->find($id);
        if (! $p) {
            return;
        }
        $v = $variant ? collect($p->variants ?? [])->firstWhere('label', $variant) : null;
        if ($variant && ! $v) {
            return;
        }
        $max = $v ? 99 : $p->stock;
        if ($max <= 0) {
            return;
        }

        $key = $p->id.'::'.($v['label'] ?? '');
        $items = $this->items();
        if (isset($items[$key])) {
            if ($items[$key]['qty'] >= $max) {
                $this->dispatch('toast', message: 'No hay más unidades disponibles');

                return;
            }
            $items[$key]['qty']++;
        } else {
            $items[$key] = [
                'key' => $key, 'productId' => $p->id, 'name' => $p->name, 'brand' => $p->brand, 'sku' => $p->sku,
                'image' => $p->cover(), 'variant' => $v['label'] ?? null,
                'price' => (float) ($v ? $v['price'] : $p->finalPrice()), 'qty' => 1, 'max' => $max,
            ];
        }
        $this->save($items);
        $this->dispatch('toast', message: $p->name.($v ? " ({$v['label']})" : '').' añadido');
    }

    public function setQty(string $key, int $qty): void
    {
        $items = $this->items();
        if (! isset($items[$key])) {
            return;
        }
        if ($qty <= 0) {
            unset($items[$key]);
        } else {
            $items[$key]['qty'] = min($qty, $items[$key]['max'] ?: 99);
        }
        $this->save($items);
    }

    public function remove(string $key): void
    {
        $items = $this->items();
        unset($items[$key]);
        $this->save($items);
    }

    private function total(): float
    {
        return array_sum(array_map(fn ($i) => $i['price'] * $i['qty'], $this->items()));
    }

    private function coupons(float $total): int
    {
        $r = Setting::get('raffle');

        return $r['active'] && (float) $r['ticketAmount'] > 0 ? (int) floor($total / (float) $r['ticketAmount']) : 0;
    }

    public function checkout(): ?string
    {
        $this->validate([
            'customer.name' => 'required|string|max:80',
            'customer.city' => 'required|string|max:60',
            'customer.phone' => 'nullable|string|max:30',
            'customer.notes' => 'nullable|string|max:500',
        ], [], ['customer.name' => 'nombre', 'customer.city' => 'ciudad']);

        $items = array_values($this->items());
        if (! $items) {
            return null;
        }
        session(['customer' => $this->customer]);

        $total = $this->total();
        $coupons = $this->coupons($total);
        $order = Order::create([
            'items' => array_map(fn ($i) => array_intersect_key($i, array_flip(['productId', 'name', 'brand', 'sku', 'variant', 'price', 'qty'])), $items),
            'total' => $total,
            'customer_name' => trim($this->customer['name']),
            'customer_phone' => trim($this->customer['phone']),
            'customer_city' => trim($this->customer['city']),
            'customer_notes' => trim($this->customer['notes']),
            'status' => 'nuevo',
            'coupons' => $coupons,
        ]);

        $s = store();
        $lines = array_map(fn ($i) => "• {$i['qty']} x {$i['name']}".($i['variant'] ? " ({$i['variant']})" : '')." — SKU {$i['sku']} — ".money($i['price'] * $i['qty']), $items);
        $msg = array_filter([
            "Hola {$s['name']}, quiero hacer este pedido:", '',
            ...$lines, '',
            '*Total: '.money($total).'*',
            $coupons ? "Cupones para el sorteo: {$coupons}" : null, '',
            'Nombre: '.$this->customer['name'],
            'Ciudad: '.$this->customer['city'],
            $this->customer['phone'] ? 'Teléfono: '.$this->customer['phone'] : null,
            $this->customer['notes'] ? 'Notas: '.$this->customer['notes'] : null,
            'Pedido #'.$order->code,
        ], fn ($l) => $l !== null);

        $this->save([]);

        return wa_link($s['whatsapp'], implode("\n", $msg));
    }

    public function render()
    {
        $total = $this->total();

        return view('livewire.cart', [
            'items' => array_values($this->items()),
            'total' => $total,
            'coupons' => $this->coupons($total),
        ]);
    }
}

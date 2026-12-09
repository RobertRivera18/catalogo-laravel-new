<?php

namespace Tests\Feature;

use App\Livewire\Admin\Orders;
use App\Livewire\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_catalogo_publico_carga(): void
    {
        $this->get('/')->assertOk()->assertSee('Mostrando 16 de 16 piezas')->assertSee('Marea Abisal');
        $this->get('/?q=yara')->assertOk()->assertSee('Mostrando 2 de 2 piezas');
    }

    public function test_panel_requiere_sesion(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs(User::first())->get('/admin/productos')->assertOk()->assertSee('Productos');
    }

    public function test_pedido_por_whatsapp_registra_la_orden(): void
    {
        $p = Product::where('sku', '10152')->first();

        $url = Livewire::test(Cart::class)
            ->call('add', $p->id)
            ->set('customer.name', 'Ana')
            ->set('customer.city', 'Quito')
            ->call('checkout')
            ->assertHasNoErrors()
            ->effects['returns'][0] ?? null;

        $this->assertStringStartsWith('https://wa.me/593990000000?text=', $url);
        $this->assertSame(8, Order::count());
        $this->assertSame('Ana', Order::latest('id')->first()->customer_name);
    }

    public function test_confirmar_pedido_descuenta_stock(): void
    {
        $order = Order::where('status', 'nuevo')->first();
        $item = collect($order->items)->firstWhere('variant', null);
        $before = Product::find($item['productId'])->stock;

        Livewire::actingAs(User::first())->test(Orders::class)->call('changeStatus', $order->id, 'confirmado', true);

        $this->assertSame(max(0, $before - $item['qty']), Product::find($item['productId'])->stock);
        $this->assertTrue($order->fresh()->stock_applied);
    }
}

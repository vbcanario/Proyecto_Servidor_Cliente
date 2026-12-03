<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    private function variant(int $stock = 5): Variant
    {
        $brand = Brand::create(['name' => 'Nike']);
        $product = Product::create([
            'brand_id' => $brand->id, 'name' => 'Air Test', 'category' => 'urbanas',
            'price' => 100, 'cost' => 50, 'accent' => '#e10600', 'featured' => true, 'active' => true,
        ]);
        return Variant::create(['product_id' => $product->id, 'size' => 42, 'color' => 'Negro', 'stock' => $stock]);
    }

    private function user(string $role): User
    {
        return User::forceCreate([
            'name' => ucfirst($role), 'email' => "$role@test.dev", 'password' => bcrypt('password'), 'role' => $role,
        ]);
    }

    public function test_catalog_filters_by_get_parameters(): void
    {
        $this->variant();

        $this->get('/catalogo?q=Air')->assertOk()->assertSee('Air Test');
        $this->get('/catalogo?q=zzzz')->assertOk()->assertDontSee('Air Test');
        $this->get('/catalogo?size=44')->assertOk()->assertDontSee('Air Test');
    }

    public function test_add_to_cart_via_json_and_session(): void
    {
        $v = $this->variant();

        $this->postJson('/carrito/anadir', ['variant_id' => $v->id, 'qty' => 2])
            ->assertOk()->assertJson(['ok' => true, 'count' => 2]);

        $this->assertSame([$v->id => 2], session('cart'));
    }

    public function test_cannot_add_more_than_stock(): void
    {
        $v = $this->variant(1);

        $this->postJson('/carrito/anadir', ['variant_id' => $v->id, 'qty' => 2])->assertStatus(422);
    }

    public function test_guest_checkout_creates_order_and_decrements_stock(): void
    {
        $v = $this->variant(5);
        $this->postJson('/carrito/anadir', ['variant_id' => $v->id, 'qty' => 2]);

        $this->post('/checkout', [
            'customer_name' => 'Invitado', 'customer_email' => 'inv@test.dev',
            'address' => 'Calle 1', 'city' => 'Madrid', 'zip' => '28001',
            'delivery' => 'estandar', 'payment' => 'tarjeta',
        ])->assertRedirect();

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals(200.0, $order->subtotal);
        $this->assertEquals(0.0, $order->shipping);      // 200 € ≥ 100 € → envío gratis
        $this->assertSame(3, $v->fresh()->stock);
    }

    public function test_checkout_validates_zip(): void
    {
        $v = $this->variant();
        $this->postJson('/carrito/anadir', ['variant_id' => $v->id]);

        $this->post('/checkout', [
            'customer_name' => 'A', 'customer_email' => 'a@b.es', 'address' => 'x', 'city' => 'y',
            'zip' => '12', 'delivery' => 'estandar', 'payment' => 'tarjeta',
        ])->assertSessionHasErrors('zip');
    }

    public function test_roles_restrict_access(): void
    {
        $this->get('/personal/pedidos')->assertRedirect('/login');

        $this->actingAs($this->user('cliente'))->get('/personal/pedidos')->assertForbidden();
        $this->actingAs($this->user('empleado'))->get('/personal/pedidos')->assertOk();
        $this->actingAs($this->user('empleado'))->get('/admin/productos')->assertForbidden();
        $this->actingAs($this->user('administrador'))->get('/admin/productos')->assertOk();
        $this->actingAs($this->user('socio'))->get('/socios')->assertOk();
        $this->actingAs($this->user('socio'))->get('/admin/productos')->assertForbidden();
    }

    public function test_resale_estimate_and_automatic_rejection(): void
    {
        $client = $this->user('cliente');
        $payload = [
            'brand' => 'Nike', 'model' => 'Dunk', 'size' => 42, 'condition' => 8,
            'demand' => 'alta', 'retail_price' => 130, 'has_box' => 1,
        ];

        $this->actingAs($client)->postJson('/reventa/estimar', $payload)
            ->assertOk()->assertJsonPath('meets_minimum', true);

        $this->actingAs($client)->post('/reventa', array_merge($payload, ['condition' => 2]));
        $this->assertDatabaseHas('resale_requests', ['status' => 'rechazada', 'condition' => 2]);
    }

    public function test_register_always_creates_a_customer(): void
    {
        $this->post('/registro', [
            'name' => 'Nuevo', 'email' => 'nuevo@test.dev', 'password' => 'secreto123',
            'password_confirmation' => 'secreto123', 'role' => 'administrador',
        ])->assertRedirect('/');

        $this->assertSame('cliente', User::where('email', 'nuevo@test.dev')->first()->role);
    }
}

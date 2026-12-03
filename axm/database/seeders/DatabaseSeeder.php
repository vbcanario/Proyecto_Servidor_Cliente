<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ResaleRequest;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(42); // datos de demostración reproducibles

        // ---- Usuarios de demostración (contraseña: password) ----
        $pass = Hash::make('password');
        $staff = [
            ['Ana Administradora', 'admin@axm.test', 'administrador'],
            ['Eva Empleada', 'empleado@axm.test', 'empleado'],
            ['Sergio Socio', 'socio@axm.test', 'socio'],
            ['Carla Cliente', 'cliente@axm.test', 'cliente'],
        ];
        foreach ($staff as [$name, $email, $role]) {
            User::forceCreate(['name' => $name, 'email' => $email, 'password' => $pass, 'role' => $role]);
        }
        $customers = [User::where('email', 'cliente@axm.test')->first()];
        foreach (['Lucas Pérez', 'Marta Gil', 'Iván Ruiz', 'Noa Sanz'] as $i => $name) {
            $customers[] = User::forceCreate([
                'name' => $name, 'email' => 'cliente' . ($i + 2) . '@axm.test', 'password' => $pass, 'role' => 'cliente',
            ]);
        }

        // ---- Marcas ----
        $brands = [];
        foreach (['Jordan', 'Nike', 'Adidas', 'New Balance', 'Puma'] as $name) {
            $brands[$name] = Brand::create(['name' => $name]);
        }

        // ---- Catálogo: [marca, nombre, categoría, precio, destacado, color de acento, colores] ----
        $catalog = [
            ['Jordan', 'Air Jordan 1 Retro High', 'edicion-limitada', 189.99, true, '#e10600', ['Rojo/Negro', 'Blanco']],
            ['Jordan', 'Air Jordan 4 Military', 'edicion-limitada', 219.99, true, '#5b6b8c', ['Gris', 'Azul']],
            ['Nike', 'Air Force 1 07', 'urbanas', 119.99, true, '#f5f5f5', ['Blanco', 'Negro']],
            ['Nike', 'Pegasus 41', 'deportivas', 139.99, false, '#ff7a1a', ['Naranja', 'Negro']],
            ['Nike', 'Dunk Low Panda', 'urbanas', 129.99, false, '#1c1c1c', ['Negro/Blanco']],
            ['Adidas', 'Campus 00s', 'urbanas', 109.99, true, '#2f6f4f', ['Verde', 'Gris']],
            ['Adidas', 'Samba OG', 'urbanas', 119.99, false, '#c8a46a', ['Negro', 'Crema']],
            ['Adidas', 'Ultraboost 5', 'deportivas', 189.99, false, '#2b2b2b', ['Negro', 'Blanco']],
            ['New Balance', '9060', 'urbanas', 159.99, true, '#9aa4b2', ['Gris', 'Beige']],
            ['New Balance', '550', 'urbanas', 129.99, false, '#e9e4d6', ['Blanco/Verde']],
            ['New Balance', 'Fresh Foam 1080', 'deportivas', 169.99, false, '#3b82f6', ['Azul', 'Negro']],
            ['Puma', 'Speedcat OG', 'edicion-limitada', 99.99, false, '#e10600', ['Rojo', 'Negro']],
        ];

        $products = [];
        foreach ($catalog as $i => [$brand, $name, $cat, $price, $featured, $accent, $colors]) {
            $product = Product::create([
                'brand_id' => $brands[$brand]->id,
                'name' => $name,
                'category' => $cat,
                'description' => "{$brand} {$name}: una zapatilla pensada para quien quiere ir un paso por delante. Materiales premium, ajuste cómodo y diseño reconocible.",
                'price' => $price,
                'cost' => round($price * 0.58, 2),
                'accent' => $accent,
                'featured' => $featured,
                'active' => true,
            ]);
            foreach ($colors as $color) {
                foreach ([39, 40, 41, 42, 43, 44, 45] as $size) {
                    Variant::create([
                        'product_id' => $product->id, 'size' => $size, 'color' => $color,
                        'stock' => mt_rand(0, 100) < 12 ? 0 : mt_rand(1, 12),
                    ]);
                }
            }
            $products[] = $product->fresh('variants');
        }

        // ---- Cupones ----
        foreach ([['AXM10', 10], ['STAYAHEAD', 15], ['BLACKFRIDAY', 25]] as [$code, $pc]) {
            Coupon::create(['code' => $code, 'percent' => $pc, 'active' => $code !== 'BLACKFRIDAY']);
        }

        // ---- Pedidos históricos (6 meses) para los paneles ----
        $statuses = ['entregado', 'entregado', 'entregado', 'en_camino', 'procesando', 'devuelto'];
        for ($n = 0; $n < 70; $n++) {
            $customer = $customers[array_rand($customers)];
            $date = now()->subDays(mt_rand(0, 170))->setTime(mt_rand(9, 21), mt_rand(0, 59));
            $picked = [];
            $subtotal = 0;
            foreach ((array) array_rand($products, mt_rand(1, 3)) as $idx) {
                $product = $products[$idx];
                $variant = $product->variants->random();
                $qty = mt_rand(1, 2);
                $picked[] = [$product, $variant, $qty];
                $subtotal += $product->price * $qty;
            }
            $delivery = mt_rand(0, 3) === 0 ? 'express' : 'estandar';
            $shipping = shipping_cost($delivery, $subtotal);
            $order = Order::create([
                'user_id' => $customer->id,
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'address' => 'Calle Mayor ' . mt_rand(1, 99),
                'city' => ['Madrid', 'Sevilla', 'Valencia', 'Bilbao'][mt_rand(0, 3)],
                'zip' => (string) mt_rand(10000, 49999),
                'delivery' => $delivery,
                'payment' => ['tarjeta', 'paypal', 'contrareembolso'][mt_rand(0, 2)],
                'status' => $date->diffInDays(now()) > 14 ? 'entregado' : $statuses[array_rand($statuses)],
                'subtotal' => $subtotal,
                'discount' => 0,
                'shipping' => $shipping,
                'total' => $subtotal + $shipping,
            ]);
            foreach ($picked as [$product, $variant, $qty]) {
                $order->lines()->create([
                    'variant_id' => $variant->id,
                    'product_name' => $product->brand->name . ' ' . $product->name,
                    'size' => $variant->size, 'color' => $variant->color, 'quantity' => $qty,
                    'unit_price' => $product->price, 'unit_cost' => $product->cost,
                ]);
            }
            $order->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
        }

        // ---- Solicitudes de reventa de ejemplo ----
        ResaleRequest::create([
            'user_id' => $customers[0]->id, 'brand' => 'Nike', 'model' => 'Dunk Low Retro', 'size' => 42,
            'condition' => 8, 'has_box' => true, 'has_accessories' => false, 'authenticity_proof' => false,
            'demand' => 'alta', 'retail_price' => 130, 'estimate_min' => 105, 'estimate_max' => 125, 'status' => 'pendiente',
        ]);
    }
}

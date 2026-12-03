<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Variant;
use Illuminate\Contracts\Session\Session;

/**
 * Carrito guardado en la SESIÓN del servidor.
 * Estructura: $session['cart'] = [ variant_id => cantidad, ... ]  (array asociativo)
 */
class Cart
{
    public function __construct(private Session $session)
    {
    }

    /** @return array<int,int> */
    public function raw(): array
    {
        return $this->session->get('cart', []);
    }

    public function add(int $variantId, int $qty = 1): void
    {
        $cart = $this->raw();
        $cart[$variantId] = ($cart[$variantId] ?? 0) + max(1, $qty);
        $this->session->put('cart', $cart);
    }

    public function set(int $variantId, int $qty): void
    {
        $cart = $this->raw();
        if ($qty <= 0) {
            unset($cart[$variantId]);
        } else {
            $cart[$variantId] = $qty;
        }
        $this->session->put('cart', $cart);
    }

    public function remove(int $variantId): void
    {
        $this->set($variantId, 0);
    }

    public function clear(): void
    {
        $this->session->forget(['cart', 'cart_coupon']);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function isEmpty(): bool
    {
        return count($this->raw()) === 0;
    }

    /**
     * Matriz de líneas: cada fila es un array con los datos de la variante.
     * Ajusta la cantidad al stock disponible.
     *
     * @return array<int,array<string,mixed>>
     */
    public function lines(): array
    {
        $variants = Variant::with('product.brand')
            ->whereIn('id', array_keys($this->raw()))
            ->get()
            ->keyBy('id');

        $lines = [];
        foreach ($this->raw() as $variantId => $qty) {
            $variant = $variants->get($variantId);
            if (! $variant || ! $variant->product->active) {
                continue;
            }
            $qty = min($qty, $variant->stock);
            if ($qty < 1) {
                continue;
            }
            $lines[] = [
                'variant_id' => $variant->id,
                'product_id' => $variant->product_id,
                'name' => $variant->product->brand->name . ' ' . $variant->product->name,
                'size' => $variant->size,
                'color' => $variant->color,
                'accent' => $variant->product->accent,
                'stock' => $variant->stock,
                'qty' => $qty,
                'price' => $variant->product->price,
                'cost' => $variant->product->cost,
                'total' => round($variant->product->price * $qty, 2),
            ];
        }
        return $lines;
    }

    public function coupon(): ?Coupon
    {
        $code = $this->session->get('cart_coupon');
        return $code ? Coupon::where('code', $code)->where('active', true)->first() : null;
    }

    public function applyCoupon(string $code): ?Coupon
    {
        $coupon = Coupon::where('code', strtoupper(trim($code)))->where('active', true)->first();
        if ($coupon) {
            $this->session->put('cart_coupon', $coupon->code);
        }
        return $coupon;
    }

    public function removeCoupon(): void
    {
        $this->session->forget('cart_coupon');
    }

    /**
     * Totales calculados en PHP.
     *
     * @return array{subtotal:float,discount:float,shipping:float,total:float,missing_free:float,count:int}
     */
    public function totals(string $delivery = 'estandar'): array
    {
        $lines = $this->lines();
        $subtotal = round(array_sum(array_column($lines, 'total')), 2);
        $coupon = $this->coupon();
        $discount = $coupon ? round($subtotal * $coupon->percent / 100, 2) : 0.0;
        $after = $subtotal - $discount;
        $shipping = shipping_cost($delivery, $after);

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping' => $shipping,
            'total' => round($after + $shipping, 2),
            'missing_free' => max(0, round(free_shipping_threshold() - $after, 2)),
            'count' => array_sum(array_column($lines, 'qty')),
        ];
    }
}

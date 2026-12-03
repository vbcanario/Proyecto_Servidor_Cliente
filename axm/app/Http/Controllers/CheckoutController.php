<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Variant;
use App\Services\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private Cart $cart)
    {
    }

    public function show(Request $request): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Tu carrito está vacío.');
        }

        return view('shop.checkout', [
            'lines' => $this->cart->lines(),
            'totals' => $this->cart->totals(),
            'coupon' => $this->cart->coupon(),
            'user' => $request->user(),
            'threshold' => free_shipping_threshold(),
        ]);
    }

    /** Recalcula totales según el tipo de entrega elegido (llamada fetch desde el paso 3). */
    public function totals(Request $request): JsonResponse
    {
        $delivery = in_array($request->input('delivery'), ['estandar', 'express'], true)
            ? $request->input('delivery') : 'estandar';

        return response()->json($this->cart->totals($delivery));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:80'],
            'customer_email' => ['required', 'email', 'max:120'],
            'address' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:80'],
            'zip' => ['required', 'regex:/^\d{5}$/'],
            'delivery' => ['required', 'in:estandar,express'],
            'payment' => ['required', 'in:tarjeta,paypal,contrareembolso'],
        ], ['zip.regex' => 'El código postal debe tener 5 dígitos.']);

        $lines = $this->cart->lines();
        if (empty($lines)) {
            return redirect()->route('cart')->with('error', 'Tu carrito está vacío.');
        }
        $totals = $this->cart->totals($data['delivery']);
        $coupon = $this->cart->coupon();

        try {
            $order = DB::transaction(function () use ($data, $lines, $totals, $coupon, $request) {
                $order = Order::create($data + [
                    'user_id' => $request->user()?->id,
                    'status' => 'procesando',
                    'coupon_code' => $coupon?->code,
                    'subtotal' => $totals['subtotal'],
                    'discount' => $totals['discount'],
                    'shipping' => $totals['shipping'],
                    'total' => $totals['total'],
                ]);

                foreach ($lines as $line) {
                    // Bloqueamos la variante para evitar vender stock que ya no existe.
                    $variant = Variant::lockForUpdate()->find($line['variant_id']);
                    if (! $variant || $variant->stock < $line['qty']) {
                        throw new \RuntimeException("Sin stock suficiente de {$line['name']} (talla {$line['size']}).");
                    }
                    $variant->decrement('stock', $line['qty']);

                    $order->lines()->create([
                        'variant_id' => $variant->id,
                        'product_name' => $line['name'],
                        'size' => $line['size'],
                        'color' => $line['color'],
                        'quantity' => $line['qty'],
                        'unit_price' => $line['price'],
                        'unit_cost' => $line['cost'],
                    ]);
                }
                return $order;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('cart')->with('error', $e->getMessage());
        }

        $this->cart->clear();
        $request->session()->put('last_order_id', $order->id);

        return redirect()->route('orders.show', $order);
    }
}

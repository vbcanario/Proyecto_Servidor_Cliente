<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use App\Services\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private Cart $cart)
    {
    }

    public function index(): View
    {
        return view('shop.cart', [
            'lines' => $this->cart->lines(),
            'totals' => $this->cart->totals(),
            'coupon' => $this->cart->coupon(),
        ]);
    }

    public function add(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:variants,id'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $variant = Variant::with('product')->findOrFail($data['variant_id']);
        $qty = (int) ($data['qty'] ?? 1);
        $inCart = $this->cart->raw()[$variant->id] ?? 0;

        if (! $variant->product->active || $variant->stock < $inCart + $qty) {
            $msg = 'No hay stock suficiente para esa talla y color.';
            return $request->wantsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $this->cart->add($variant->id, $qty);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'message' => 'Añadido al carrito', 'count' => $this->cart->count()]);
        }
        return back()->with('ok', 'Producto añadido al carrito.');
    }

    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer'],
            'qty' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        $this->cart->set($data['variant_id'], $data['qty']);

        return $this->respond($request);
    }

    public function remove(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['variant_id' => ['required', 'integer']]);
        $this->cart->remove($data['variant_id']);

        return $this->respond($request);
    }

    public function coupon(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:30']]);
        $coupon = $this->cart->applyCoupon($data['code']);

        if (! $coupon) {
            return $request->wantsJson()
                ? response()->json(['ok' => false, 'message' => 'Cupón no válido.'], 422)
                : back()->with('error', 'Cupón no válido.');
        }
        return $this->respond($request, "Cupón {$coupon->code} aplicado (-{$coupon->percent} %).");
    }

    public function removeCoupon(Request $request): JsonResponse|RedirectResponse
    {
        $this->cart->removeCoupon();
        return $this->respond($request, 'Cupón eliminado.');
    }

    /** Devuelve el estado del carrito: JSON para fetch(), redirección para formularios normales. */
    private function respond(Request $request, ?string $message = null): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson()) {
            $coupon = $this->cart->coupon();
            return response()->json([
                'ok' => true,
                'message' => $message,
                'count' => $this->cart->count(),
                'lines' => $this->cart->lines(),
                'totals' => $this->cart->totals($request->input('delivery', 'estandar')),
                'coupon' => $coupon ? ['code' => $coupon->code, 'percent' => $coupon->percent] : null,
            ]);
        }
        return redirect()->route('cart')->with('ok', $message ?? 'Carrito actualizado.');
    }
}

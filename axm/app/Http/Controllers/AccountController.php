<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ResaleRequest;
use App\Services\ResaleValuator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function orders(Request $request): View
    {
        return view('account.orders', [
            'orders' => $request->user()->orders()->withCount('lines')->latest()->get(),
        ]);
    }

    /** Ticket / confirmación de pedido (dueño, invitado que acaba de comprar, o personal). */
    public function showOrder(Request $request, Order $order): View
    {
        $user = $request->user();
        $allowed = ($user && ($order->user_id === $user->id || $user->hasRole('empleado', 'administrador')))
            || $request->session()->get('last_order_id') === $order->id;
        abort_unless($allowed, 403);

        return view('account.order', ['order' => $order->load('lines')]);
    }

    public function resaleIndex(Request $request): View
    {
        return view('account.resale', [
            'requests' => $request->user()->resaleRequests()->latest()->get(),
        ]);
    }

    /** Estimación en vivo (la llama fetch() desde el formulario). */
    public function resaleEstimate(Request $request): JsonResponse
    {
        $data = $this->validateResale($request);
        $valuator = $this->valuator($data);

        return response()->json([
            'ok' => true,
            'range' => $valuator->range(),
            'meets_minimum' => $valuator->meetsMinimum(),
        ]);
    }

    public function resaleStore(Request $request): RedirectResponse
    {
        $data = $this->validateResale($request);
        $valuator = $this->valuator($data);
        $range = $valuator->range();
        $ok = $valuator->meetsMinimum();

        ResaleRequest::create([
            'user_id' => $request->user()->id,
            'brand' => $data['brand'],
            'model' => $data['model'],
            'size' => $data['size'],
            'condition' => $data['condition'],
            'has_box' => $request->boolean('has_box'),
            'has_accessories' => $request->boolean('has_accessories'),
            'authenticity_proof' => $request->boolean('authenticity_proof'),
            'demand' => $data['demand'],
            'retail_price' => $data['retail_price'],
            'estimate_min' => $range['min'],
            'estimate_max' => $range['max'],
            'status' => $ok ? 'pendiente' : 'rechazada',
            'reason' => $ok ? null : 'No alcanza el estado mínimo exigido (4/10).',
        ]);

        return redirect()->route('resale.index')->with(
            $ok ? 'ok' : 'error',
            $ok ? 'Solicitud enviada. Un empleado la revisará.' : 'La solicitud no cumple los criterios mínimos.'
        );
    }

    private function validateResale(Request $request): array
    {
        return $request->validate([
            'brand' => ['required', 'string', 'max:40'],
            'model' => ['required', 'string', 'max:80'],
            'size' => ['required', 'integer', 'between:30,50'],
            'condition' => ['required', 'integer', 'between:1,10'],
            'demand' => ['required', 'in:baja,media,alta'],
            'retail_price' => ['required', 'integer', 'between:20,2000'],
        ]);
    }

    private function valuator(array $data): ResaleValuator
    {
        return new ResaleValuator(
            retailPrice: (int) $data['retail_price'],
            condition: (int) $data['condition'],
            hasBox: request()->boolean('has_box'),
            hasAccessories: request()->boolean('has_accessories'),
            authenticityProof: request()->boolean('authenticity_proof'),
            demand: $data['demand'],
        );
    }
}

<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\ResaleRequest;
use App\Models\Variant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function orders(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $orders = Order::withCount('lines')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()->paginate(15)->withQueryString();

        return view('staff.orders', ['orders' => $orders, 'status' => $status]);
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:' . implode(',', array_keys(Order::STATUSES))]]);

        // Si se devuelve un pedido, reponemos el stock (solo la primera vez).
        if ($data['status'] === 'devuelto' && $order->status !== 'devuelto') {
            foreach ($order->lines as $line) {
                if ($line->variant_id) {
                    Variant::where('id', $line->variant_id)->increment('stock', $line->quantity);
                }
            }
        }
        $order->update($data);
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'pedido.estado',
            'detail' => "Pedido #{$order->id} → {$data['status']}",
        ]);

        return back()->with('ok', "Pedido #{$order->id} actualizado.");
    }

    public function inventory(): View
    {
        $products = Product::with('brand', 'variants')->orderBy('name')->get();
        return view('staff.inventory', compact('products'));
    }

    public function updateStock(Request $request, Variant $variant): RedirectResponse
    {
        $data = $request->validate(['stock' => ['required', 'integer', 'min:0', 'max:9999']]);
        $variant->update($data);
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'stock.ajuste',
            'detail' => "Variante #{$variant->id} ({$variant->product->name} {$variant->size}) → {$data['stock']} uds.",
        ]);

        return back()->with('ok', 'Stock actualizado.');
    }

    public function resale(): View
    {
        return view('staff.resale', [
            'requests' => ResaleRequest::with('user')->latest()->get(),
        ]);
    }

    public function decideResale(Request $request, ResaleRequest $resale): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'in:aprobada,rechazada'],
            'reason' => ['required_if:decision,rechazada', 'nullable', 'string', 'max:200'],
        ], ['reason.required_if' => 'Indica el motivo del rechazo.']);

        $resale->update(['status' => $data['decision'], 'reason' => $data['reason'] ?? null]);
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'reventa.' . $data['decision'],
            'detail' => "Solicitud #{$resale->id} {$resale->brand} {$resale->model}",
        ]);

        return back()->with('ok', 'Solicitud #' . $resale->id . ' ' . $data['decision'] . '.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderLine;
use App\Models\Variant;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/** Dashboard de solo lectura para socios (y administradores). */
class PartnerController extends Controller
{
    public function dashboard(): View
    {
        return view('partners.dashboard', ['kpis' => $this->kpis(), 'top' => $this->topProducts()]);
    }

    public function data(): JsonResponse
    {
        return response()->json(['monthly' => $this->monthly()]);
    }

    private function validOrders()
    {
        return Order::with('lines')->where('status', '!=', 'devuelto')->get();
    }

    private function kpis(): array
    {
        $orders = $this->validOrders();
        $revenue = $orders->sum(fn ($o) => $o->subtotal - $o->discount);
        $costs = $orders->sum(fn ($o) => $o->lines->sum(fn ($l) => $l->unit_cost * $l->quantity));
        $profit = $revenue - $costs;

        return [
            'revenue' => round($revenue, 2),
            'costs' => round($costs, 2),
            'profit' => round($profit, 2),
            'margin' => $revenue > 0 ? round($profit / $revenue * 100, 1) : 0,
            'orders' => $orders->count(),
            'low_stock' => Variant::where('stock', '<=', 3)->count(),
        ];
    }

    /** Evolución de los últimos 6 meses: matriz [mes, facturación, beneficio]. */
    private function monthly(): array
    {
        $buckets = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = now()->startOfMonth()->subMonths($i);
            $buckets[$d->format('Y-m')] = ['label' => $d->translatedFormat('M'), 'revenue' => 0.0, 'profit' => 0.0];
        }
        foreach ($this->validOrders() as $order) {
            $key = $order->created_at->format('Y-m');
            if (! isset($buckets[$key])) {
                continue;
            }
            $rev = $order->subtotal - $order->discount;
            $cost = $order->lines->sum(fn ($l) => $l->unit_cost * $l->quantity);
            $buckets[$key]['revenue'] += $rev;
            $buckets[$key]['profit'] += $rev - $cost;
        }
        return array_map(fn ($b) => [
            'label' => $b['label'], 'revenue' => round($b['revenue'], 2), 'profit' => round($b['profit'], 2),
        ], array_values($buckets));
    }

    private function topProducts(): array
    {
        return OrderLine::selectRaw('product_name, SUM(quantity) as units')
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'devuelto'))
            ->groupBy('product_name')->orderByDesc('units')->take(5)
            ->get()->map(fn ($r) => ['name' => $r->product_name, 'units' => (int) $r->units])->all();
    }
}

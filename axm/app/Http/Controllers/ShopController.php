<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function home(): View
    {
        $featured = Product::with('brand', 'variants')
            ->where('active', true)->where('featured', true)->take(4)->get();
        $latest = Product::with('brand', 'variants')
            ->where('active', true)->latest()->take(4)->get();

        return view('shop.home', [
            'featured' => $featured,
            'latest' => $latest,
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    /**
     * Catálogo con filtros enviados por GET: ?q=&brand[]=&category=&size=&color=&max_price=&in_stock=1&sort=
     */
    public function catalog(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'brand' => array_map('intval', (array) $request->query('brand', [])),
            'category' => (string) $request->query('category', ''),
            'size' => (int) $request->query('size', 0),
            'color' => (string) $request->query('color', ''),
            'max_price' => (int) $request->query('max_price', 0),
            'in_stock' => $request->boolean('in_stock'),
            'sort' => (string) $request->query('sort', 'novedades'),
        ];

        $query = Product::with('brand', 'variants')->where('active', true);

        $query->when($filters['q'] !== '', function ($q) use ($filters) {
            $q->where(function ($w) use ($filters) {
                $w->where('name', 'like', '%' . $filters['q'] . '%')
                  ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', '%' . $filters['q'] . '%'));
            });
        });
        $query->when($filters['brand'], fn ($q) => $q->whereIn('brand_id', $filters['brand']));
        $query->when($filters['category'] !== '', fn ($q) => $q->where('category', $filters['category']));
        $query->when($filters['max_price'] > 0, fn ($q) => $q->where('price', '<=', $filters['max_price']));
        $query->when(
            $filters['size'] > 0 || $filters['color'] !== '' || $filters['in_stock'],
            function ($q) use ($filters) {
                $q->whereHas('variants', function ($v) use ($filters) {
                    if ($filters['size'] > 0) {
                        $v->where('size', $filters['size']);
                    }
                    if ($filters['color'] !== '') {
                        $v->where('color', $filters['color']);
                    }
                    if ($filters['in_stock']) {
                        $v->where('stock', '>', 0);
                    }
                });
            }
        );

        match ($filters['sort']) {
            'precio_asc' => $query->orderBy('price'),
            'precio_desc' => $query->orderByDesc('price'),
            'nombre' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $products = $query->paginate(9)->withQueryString();

        return view('shop.catalog', [
            'products' => $products,
            'filters' => $filters,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Product::CATEGORIES,
            'sizes' => Variant::select('size')->distinct()->orderBy('size')->pluck('size'),
            'colors' => Variant::select('color')->distinct()->orderBy('color')->pluck('color'),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->active, 404);
        $product->load('brand', 'variants');

        // Matriz JS-friendly: [{id,size,color,stock}, ...]
        $variants = $product->variants->map(fn ($v) => [
            'id' => $v->id, 'size' => $v->size, 'color' => $v->color, 'stock' => $v->stock,
        ])->values();

        $related = Product::with('brand', 'variants')->where('active', true)
            ->where('brand_id', $product->brand_id)->where('id', '!=', $product->id)->take(3)->get();

        return view('shop.product', compact('product', 'variants', 'related'));
    }

    /** Página pensada para abrirse en una ventana emergente (window.open). */
    public function sizeGuide(): View
    {
        return view('shop.size-guide', ['chart' => size_chart()]);
    }
}

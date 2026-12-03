<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::with('brand', 'variants')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', $this->formData(new Product(['accent' => '#e10600', 'active' => true])));
    }

    public function store(Request $request): RedirectResponse
    {
        [$data, $variants] = $this->validated($request);

        $product = DB::transaction(function () use ($data, $variants) {
            $product = Product::create($data);
            $product->variants()->createMany($variants);
            return $product;
        });
        $this->log('producto.crear', $product->name);

        return redirect()->route('admin.products.index')->with('ok', 'Producto creado.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', $this->formData($product->load('variants')));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        [$data, $variants] = $this->validated($request);

        DB::transaction(function () use ($product, $data, $variants) {
            $product->update($data);
            // Reescribimos las variantes con lo enviado por el formulario dinámico.
            $product->variants()->delete();
            $product->variants()->createMany($variants);
        });
        $this->log('producto.editar', $product->name);

        return redirect()->route('admin.products.index')->with('ok', 'Producto actualizado.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Desactivar en lugar de borrar conserva el histórico de pedidos.
        $product->update(['active' => false]);
        $this->log('producto.desactivar', $product->name);

        return redirect()->route('admin.products.index')->with('ok', 'Producto desactivado.');
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Product::CATEGORIES,
        ];
    }

    /** @return array{0:array,1:array} datos del producto y matriz de variantes */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'brand_id' => ['required', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:80'],
            'category' => ['required', 'in:' . implode(',', array_keys(Product::CATEGORIES))],
            'description' => ['nullable', 'string', 'max:600'],
            'price' => ['required', 'numeric', 'min:1', 'max:5000'],
            'cost' => ['required', 'numeric', 'min:0', 'max:5000'],
            'accent' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.size' => ['required', 'integer', 'between:30,50'],
            'variants.*.color' => ['required', 'string', 'max:30'],
            'variants.*.stock' => ['required', 'integer', 'min:0', 'max:9999'],
        ], ['variants.required' => 'Añade al menos una variante (talla y color).']);

        $variants = array_values(array_map(
            fn ($v) => ['size' => (int) $v['size'], 'color' => trim($v['color']), 'stock' => (int) $v['stock']],
            $data['variants']
        ));
        unset($data['variants']);
        $data['featured'] = $request->boolean('featured');
        $data['active'] = $request->boolean('active');

        return [$data, $variants];
    }

    private function log(string $action, string $detail): void
    {
        AuditLog::create(['user_id' => Auth::id(), 'action' => $action, 'detail' => $detail]);
    }
}

@extends('layouts.app')
@section('title', $product->exists ? 'Editar producto' : 'Nuevo producto')
@section('content')
<section class="section">
  <h1 style="font-size:2.2rem">{{ $product->exists ? 'Editar' : 'Nuevo' }} producto</h1>
  @include('staff._nav')

  <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" novalidate data-validate>
    @csrf
    @if($product->exists) @method('PUT') @endif

    @if($errors->any())<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

    <div class="grid-2">
      <div class="field"><label for="name">Nombre</label><input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required></div>
      <div class="field"><label for="brand_id">Marca</label>
        <select id="brand_id" name="brand_id" required>
          @foreach($brands as $b)<option value="{{ $b->id }}" @selected(old('brand_id', $product->brand_id) == $b->id)>{{ $b->name }}</option>@endforeach
        </select></div>
    </div>
    <div class="grid-3">
      <div class="field"><label for="category">Categoría</label>
        <select id="category" name="category">
          @foreach($categories as $k => $label)<option value="{{ $k }}" @selected(old('category', $product->category) === $k)>{{ $label }}</option>@endforeach
        </select></div>
      <div class="field"><label for="price">Precio (€)</label><input type="number" step="0.01" min="1" id="price" name="price" value="{{ old('price', $product->price) }}" required></div>
      <div class="field"><label for="cost">Coste (€)</label><input type="number" step="0.01" min="0" id="cost" name="cost" value="{{ old('cost', $product->cost) }}" required></div>
    </div>
    <div class="grid-2">
      <div class="field"><label for="accent">Color del dibujo</label><input type="color" id="accent" name="accent" value="{{ old('accent', $product->accent ?: '#e10600') }}"></div>
      <div>
        <label class="check field" style="margin-top:1.6rem"><input type="checkbox" name="featured" value="1" @checked(old('featured', $product->featured))> Destacado en portada</label>
        <label class="check field"><input type="checkbox" name="active" value="1" @checked(old('active', $product->active))> Activo (visible en tienda)</label>
      </div>
    </div>
    <div class="field"><label for="description">Descripción</label><textarea id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea></div>

    <h3>Variantes (talla · color · stock)</h3>
    <div id="variantRows">
      @php $rows = old('variants', $product->exists ? $product->variants->map(fn($v) => ['size' => $v->size, 'color' => $v->color, 'stock' => $v->stock])->all() : [['size' => 42, 'color' => '', 'stock' => 5]]); @endphp
      @foreach($rows as $i => $r)
        <div class="variant-row">
          <input type="number" name="variants[{{ $i }}][size]" value="{{ $r['size'] }}" min="30" max="50" aria-label="Talla" required>
          <input type="text" name="variants[{{ $i }}][color]" value="{{ $r['color'] }}" placeholder="Color" aria-label="Color" required>
          <input type="number" name="variants[{{ $i }}][stock]" value="{{ $r['stock'] }}" min="0" aria-label="Stock" required>
          <button type="button" class="btn btn-sm btn-ghost js-del-variant">Quitar</button>
        </div>
      @endforeach
    </div>
    <p><button type="button" class="btn btn-sm btn-ghost" id="addVariant">+ Añadir variante</button></p>

    <button class="btn btn-red">Guardar producto</button>
    <a class="btn btn-ghost" href="{{ route('admin.products.index') }}">Cancelar</a>
  </form>
</section>
@endsection

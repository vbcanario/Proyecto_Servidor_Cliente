@php $inStock = $product->variants->where('stock', '>', 0); @endphp
<article class="card">
  <div class="card-art">
    @if($product->category === 'edicion-limitada')<span class="tag">Edición limitada</span>@endif
    <button type="button" class="fav" data-fav="{{ $product->id }}" aria-pressed="false" aria-label="Añadir a favoritos">♥</button>
    <a href="{{ route('product', $product) }}" aria-label="{{ $product->name }}"><x-sneaker :color="$product->accent" /></a>
  </div>
  <div class="card-body">
    <span class="card-brand">{{ $product->brand->name }} · {{ $product->categoryLabel() }}</span>
    <a class="card-title" href="{{ route('product', $product) }}">{{ $product->name }}</a>
    <span class="price">{{ money($product->price) }}</span>
    @if($inStock->isEmpty())
      <span class="low-stock">Agotado</span>
    @else
      <div class="quick">
        <label class="sr-only" style="position:absolute;left:-999px" for="v{{ $product->id }}">Talla y color</label>
        <select id="v{{ $product->id }}">
          @foreach($inStock->sortBy(['size', 'color']) as $v)
            <option value="{{ $v->id }}">EU {{ $v->size }} · {{ $v->color }}{{ $v->stock <= 3 ? ' (¡últimas!)' : '' }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-sm js-quick-add" data-select="v{{ $product->id }}">Añadir</button>
      </div>
    @endif
  </div>
</article>

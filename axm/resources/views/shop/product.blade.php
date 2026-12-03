@extends('layouts.app')
@section('title', $product->brand->name . ' ' . $product->name)
@section('content')
<section class="section">
  <p class="muted"><a href="{{ route('catalog') }}">Catálogo</a> / {{ $product->brand->name }}</p>
  <div class="product">
    <div class="product-art"><x-sneaker :color="$product->accent" /></div>
    <div>
      <span class="eyebrow">{{ $product->brand->name }} · {{ $product->categoryLabel() }}</span>
      <h1 style="font-size:2.2rem">{{ $product->name }}</h1>
      <p class="price" style="font-size:1.8rem">{{ money($product->price) }}</p>
      <p>{{ $product->description }}</p>

      {{-- El selector se construye en JS a partir de la matriz de variantes --}}
      <h3>Color</h3>
      <div class="pills" id="colorPills" role="group" aria-label="Color"></div>
      <h3>Talla (EU) <button type="button" class="btn-link" id="openSizeGuide">Guía de tallas</button></h3>
      <div class="pills" id="sizePills" role="group" aria-label="Talla"></div>
      <p class="stock-note" id="stockNote" aria-live="polite">Elige color y talla.</p>

      <div style="display:flex;gap:.6rem;flex-wrap:wrap">
        <button type="button" class="btn btn-red" id="addBtn" disabled>Añadir al carrito</button>
        <button type="button" class="btn btn-ghost" data-fav="{{ $product->id }}" aria-pressed="false">♥ Favorito</button>
      </div>

      <div class="trust">
        <div><b>Envío 24-48 h</b><br>Gratis desde {{ money(free_shipping_threshold()) }}</div>
        <div><b>Devolución 30 días</b><br>Sin preguntas</div>
        <div><b>Stock real</b><br>Disponibilidad por talla</div>
        <div><b>Pago seguro</b><br>Datos mínimos</div>
      </div>
    </div>
  </div>

  @if($related->isNotEmpty())
    <h2 style="margin-top:3rem">Más de {{ $product->brand->name }}</h2>
    <div class="products">@foreach($related as $product) @include('shop._card') @endforeach</div>
  @endif
</section>
@endsection

@push('scripts')
<script>window.AXM_VARIANTS = @json($variants);</script>
@endpush

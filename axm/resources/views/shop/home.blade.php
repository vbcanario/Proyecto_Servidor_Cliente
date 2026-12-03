@extends('layouts.app')
@section('title', 'Inicio')
@section('content')
</main>
<section class="hero">
  <div class="container">
    <div>
      <span class="eyebrow">Zapatillas urbanas · deportivas · edición limitada</span>
      <h1>Stay <em>ahead</em>.</h1>
      <p>Catálogo claro, stock real por talla y color, y un canal de reventa con tasación controlada. Todo en una única tienda.</p>
      <a class="btn btn-red" href="{{ route('catalog') }}">Comprar novedades</a>
      <a class="btn btn-ghost" style="color:#fff;border-color:#fff" href="{{ route('catalog', ['category' => 'edicion-limitada']) }}">Ediciones limitadas</a>
    </div>
    <div class="hero-art"><x-sneaker color="#e10600" dark="#f5f5f5" /></div>
  </div>
</section>

<main class="container">
  <section class="section">
    <div class="toolbar"><h2>Marcas</h2></div>
    <div class="chips">
      @foreach($brands as $brand)
        <a class="chip" style="padding:.5rem 1rem;text-decoration:none" href="{{ route('catalog', ['brand' => [$brand->id]]) }}">{{ $brand->name }}</a>
      @endforeach
    </div>

    <div class="toolbar" style="margin-top:2rem"><h2>Destacados</h2><a href="{{ route('catalog') }}" class="red"><b>Ver todo →</b></a></div>
    <div class="products" style="grid-template-columns:repeat(auto-fill,minmax(250px,1fr))">
      @foreach($featured as $product) @include('shop._card') @endforeach
    </div>

    <div class="toolbar" style="margin-top:3rem"><h2>Novedades</h2></div>
    <div class="products" style="grid-template-columns:repeat(auto-fill,minmax(250px,1fr))">
      @foreach($latest as $product) @include('shop._card') @endforeach
    </div>

    <div class="perks" style="margin-top:3rem">
      <div class="perk"><b>1</b><h3>Compra</h3>Catálogo, carrito y checkout en 6 pasos.</div>
      <div class="perk"><b>2</b><h3>Reventa</h3>Tasación en vivo y aprobación por un empleado.</div>
      <div class="perk"><b>3</b><h3>Confianza</h3>Stock real, devoluciones y soporte.</div>
    </div>
  </section>
@endsection

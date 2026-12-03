@extends('layouts.app')
@section('title', 'Carrito')
@section('content')
<section class="section">
  <h1 style="font-size:2.4rem">Carrito</h1>

  <div id="cartEmpty" class="panel" @if(count($lines)) hidden @endif>
    Tu carrito está vacío. <a href="{{ route('catalog') }}" class="red"><b>Ir al catálogo</b></a>
  </div>

  <div class="cart-layout" id="cartLayout" @if(! count($lines)) hidden @endif>
    <div id="cartLines">
      @foreach($lines as $l)
        <div class="cart-line" data-variant="{{ $l['variant_id'] }}">
          <div class="thumb"><x-sneaker :color="$l['accent']" /></div>
          <div>
            <b>{{ $l['name'] }}</b><br>
            <span class="muted">EU {{ $l['size'] }} · {{ $l['color'] }} · {{ money($l['price']) }}</span>
            <div style="margin-top:.5rem" class="qty">
              <button type="button" data-act="dec" aria-label="Menos">−</button>
              <span>{{ $l['qty'] }}</span>
              <button type="button" data-act="inc" aria-label="Más" @disabled($l['qty'] >= $l['stock'])>+</button>
            </div>
            <button type="button" class="btn-link" data-act="remove" style="margin-left:.8rem">Quitar</button>
          </div>
          <div class="price">{{ money($l['total']) }}</div>
        </div>
      @endforeach
    </div>

    <aside class="summary">
      <h3>Resumen</h3>
      <div class="progress" aria-hidden="true"><i id="freeBar" style="width:{{ min(100, max(0, 100 - $totals['missing_free'])) }}%"></i></div>
      <p id="freeMsg" style="font-size:.85rem">
        @if($totals['missing_free'] > 0) Te faltan <b>{{ money($totals['missing_free']) }}</b> para el envío gratis.
        @else ¡Tienes <b>envío gratis</b>! @endif
      </p>
      <dl>
        <dt>Subtotal</dt><dd id="sSubtotal">{{ money($totals['subtotal']) }}</dd>
        <dt>Descuento</dt><dd id="sDiscount">− {{ money($totals['discount']) }}</dd>
        <dt>Envío</dt><dd id="sShipping">{{ $totals['shipping'] > 0 ? money($totals['shipping']) : 'Gratis' }}</dd>
        <dt class="total">Total</dt><dd class="total" id="sTotal">{{ money($totals['total']) }}</dd>
      </dl>

      <form id="couponForm" method="POST" action="{{ route('cart.coupon') }}" class="field">
        @csrf
        <label for="code">Cupón</label>
        <div style="display:flex;gap:.4rem">
          <input type="text" id="code" name="code" placeholder="AXM10" value="{{ $coupon?->code }}">
          <button class="btn btn-sm">Aplicar</button>
        </div>
        <div class="error" id="couponMsg"></div>
      </form>
      <a class="btn btn-red" style="width:100%;text-align:center" href="{{ route('checkout') }}">Finalizar compra</a>
    </aside>
  </div>
</section>
@endsection

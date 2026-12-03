@extends('layouts.app')
@section('title', 'Finalizar compra')
@section('content')
<section class="section">
  <h1 style="font-size:2.4rem">Finalizar compra</h1>

  <ol class="stepper" id="stepper" style="list-style:none;padding:0"></ol>

  <div class="checkout-layout">
    {{-- Los pasos 1–5 son secciones de un único formulario; JS los muestra de uno en uno. --}}
    <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm" novalidate>
      @csrf

      <fieldset class="step active" data-title="Datos" style="border:0;padding:0">
        <h2>1 · Tus datos</h2>
        @guest<p class="muted">Compras como invitado. <a href="{{ route('login') }}">¿Ya tienes cuenta?</a></p>@endguest
        <div class="field">
          <label for="customer_name">Nombre completo</label>
          <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', $user?->name) }}" required>
        </div>
        <div class="field">
          <label for="customer_email">Email</label>
          <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email', $user?->email) }}" required>
        </div>
      </fieldset>

      <fieldset class="step" data-title="Dirección" style="border:0;padding:0">
        <h2>2 · Dirección de envío</h2>
        <div class="field">
          <label for="address">Dirección</label>
          <input type="text" id="address" name="address" value="{{ old('address') }}" required>
        </div>
        <div class="grid-2">
          <div class="field"><label for="city">Ciudad</label><input type="text" id="city" name="city" value="{{ old('city') }}" required></div>
          <div class="field"><label for="zip">Código postal</label><input type="text" id="zip" name="zip" inputmode="numeric" pattern="\d{5}" maxlength="5" value="{{ old('zip') }}" required></div>
        </div>
      </fieldset>

      <fieldset class="step" data-title="Entrega" style="border:0;padding:0">
        <h2>3 · Método de entrega</h2>
        <label class="option"><input type="radio" name="delivery" value="estandar" checked>
          <span><b>Estándar</b> · 3-5 días · 4,95 € (gratis desde {{ money($threshold) }})</span></label>
        <label class="option"><input type="radio" name="delivery" value="express">
          <span><b>Express</b> · 24-48 h · 9,95 €</span></label>
      </fieldset>

      <fieldset class="step" data-title="Pago" style="border:0;padding:0">
        <h2>4 · Pago</h2>
        <p class="muted">Proyecto académico: el pago es simulado, no se piden datos bancarios reales.</p>
        <label class="option"><input type="radio" name="payment" value="tarjeta" checked><span><b>Tarjeta</b> (simulado)</span></label>
        <label class="option"><input type="radio" name="payment" value="paypal"><span><b>PayPal</b> (simulado)</span></label>
        <label class="option"><input type="radio" name="payment" value="contrareembolso"><span><b>Contrareembolso</b></span></label>
      </fieldset>

      <fieldset class="step" data-title="Revisión" style="border:0;padding:0">
        <h2>5 · Revisa tu pedido</h2>
        <div class="review" id="reviewBox"></div>
        <label class="check" style="margin-top:1rem"><input type="checkbox" id="terms" required> Acepto las condiciones y la política de privacidad.</label>
      </fieldset>

      @if($errors->any())
        <div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
      @endif
      <div class="error" id="stepError"></div>

      <div class="step-actions">
        <button type="button" class="btn btn-ghost" id="prevBtn">← Atrás</button>
        <button type="button" class="btn" id="nextBtn">Continuar →</button>
        <button type="submit" class="btn btn-red" id="confirmBtn" hidden>Confirmar pedido (6)</button>
      </div>
    </form>

    <aside class="summary">
      <h3>Tu pedido</h3>
      @foreach($lines as $l)
        <div style="display:flex;justify-content:space-between;gap:.5rem;font-size:.85rem;margin-bottom:.4rem">
          <span>{{ $l['qty'] }}× {{ $l['name'] }} <span class="muted">({{ $l['size'] }})</span></span><b>{{ money($l['total']) }}</b>
        </div>
      @endforeach
      <hr>
      <dl>
        <dt>Subtotal</dt><dd>{{ money($totals['subtotal']) }}</dd>
        @if($coupon)<dt>Cupón {{ $coupon->code }}</dt><dd>− {{ money($totals['discount']) }}</dd>@endif
        <dt>Envío</dt><dd id="coShipping">{{ $totals['shipping'] > 0 ? money($totals['shipping']) : 'Gratis' }}</dd>
        <dt class="total">Total</dt><dd class="total" id="coTotal">{{ money($totals['total']) }}</dd>
      </dl>
    </aside>
  </div>
</section>
@endsection

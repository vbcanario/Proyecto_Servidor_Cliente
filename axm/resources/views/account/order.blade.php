@extends('layouts.app')
@section('title', 'Pedido #' . $order->id)
@section('content')
<section class="section">
  <p class="alert alert-ok no-print">¡Gracias por tu compra! Paso 6 · Confirmación.</p>
  <div class="ticket" id="ticket">
    <div class="ticket-head">
      <div class="logo">AX<span>M</span></div>
      <div style="text-align:right"><b>Pedido #{{ $order->id }}</b><br><span class="muted">{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
    </div>
    <hr>
    <p><b>{{ $order->customer_name }}</b> · {{ $order->customer_email }}<br>
       {{ $order->address }}, {{ $order->zip }} {{ $order->city }}<br>
       Entrega {{ $order->delivery }} · Pago {{ $order->payment }} · <span class="status {{ $order->status }}">{{ $order->statusLabel() }}</span></p>
    <table>
      <thead><tr><th>Producto</th><th>Talla</th><th>Uds.</th><th style="text-align:right">Importe</th></tr></thead>
      <tbody>
        @foreach($order->lines as $l)
          <tr><td>{{ $l->product_name }} <span class="muted">({{ $l->color }})</span></td><td>{{ $l->size }}</td><td>{{ $l->quantity }}</td><td style="text-align:right">{{ money($l->unit_price * $l->quantity) }}</td></tr>
        @endforeach
      </tbody>
    </table>
    <p style="text-align:right;margin-top:1rem">
      Subtotal {{ money($order->subtotal) }}<br>
      @if($order->discount > 0)Descuento ({{ $order->coupon_code }}) − {{ money($order->discount) }}<br>@endif
      Envío {{ $order->shipping > 0 ? money($order->shipping) : 'Gratis' }}<br>
      <b style="font-size:1.3rem">Total {{ money($order->total) }}</b>
    </p>
  </div>
  <p class="no-print" style="text-align:center;margin-top:1.5rem">
    <button class="btn" id="printTicket">Imprimir ticket (nueva ventana)</button>
    <a class="btn btn-ghost" href="{{ route('catalog') }}">Seguir comprando</a>
  </p>
</section>
@endsection

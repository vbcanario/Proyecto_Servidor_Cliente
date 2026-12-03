@extends('layouts.app')
@section('title', 'Mis pedidos')
@section('content')
<section class="section">
  <h1 style="font-size:2.4rem">Mis pedidos</h1>
  @if($orders->isEmpty())
    <div class="panel">Aún no tienes pedidos. <a class="red" href="{{ route('catalog') }}"><b>Ver catálogo</b></a></div>
  @else
  <div class="table-wrap"><table>
    <thead><tr><th>Pedido</th><th>Fecha</th><th>Artículos</th><th>Estado</th><th>Total</th><th></th></tr></thead>
    <tbody>
    @foreach($orders as $o)
      <tr>
        <td><b>#{{ $o->id }}</b></td>
        <td>{{ $o->created_at->format('d/m/Y') }}</td>
        <td>{{ $o->lines_count }}</td>
        <td><span class="status {{ $o->status }}">{{ $o->statusLabel() }}</span></td>
        <td><b>{{ money($o->total) }}</b></td>
        <td><a class="btn btn-sm btn-ghost" href="{{ route('orders.show', $o) }}">Ver</a></td>
      </tr>
    @endforeach
    </tbody>
  </table></div>
  @endif
</section>
@endsection

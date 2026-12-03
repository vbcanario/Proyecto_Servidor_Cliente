@extends('layouts.app')
@section('title', 'Pedidos')
@section('content')
<section class="section">
  <h1 style="font-size:2.2rem">Pedidos</h1>
  @include('staff._nav')
  <form method="GET" class="toolbar">
    <div>
      <label for="status" style="display:inline">Estado</label>
      <select id="status" name="status" style="width:auto;display:inline-block" onchange="this.form.submit()">
        <option value="">Todos</option>
        @foreach(App\Models\Order::STATUSES as $k => $label)<option value="{{ $k }}" @selected($status === $k)>{{ $label }}</option>@endforeach
      </select>
    </div>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>Fecha</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Cambiar</th></tr></thead>
    <tbody>
    @foreach($orders as $o)
      <tr>
        <td><a href="{{ route('orders.show', $o) }}"><b>#{{ $o->id }}</b></a></td>
        <td>{{ $o->created_at->format('d/m/Y') }}</td>
        <td>{{ $o->customer_name }}<br><span class="muted">{{ $o->customer_email }}</span></td>
        <td>{{ money($o->total) }}</td>
        <td><span class="status {{ $o->status }}">{{ $o->statusLabel() }}</span></td>
        <td>
          <form method="POST" action="{{ route('staff.orders.update', $o) }}">
            @csrf
            <select name="status" aria-label="Nuevo estado">
              @foreach(App\Models\Order::STATUSES as $k => $label)<option value="{{ $k }}" @selected($o->status === $k)>{{ $label }}</option>@endforeach
            </select>
            <button class="btn btn-sm">Guardar</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table></div>
  {{ $orders->links() }}
</section>
@endsection

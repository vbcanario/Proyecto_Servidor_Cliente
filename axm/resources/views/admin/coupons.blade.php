@extends('layouts.app')
@section('title', 'Cupones')
@section('content')
<section class="section">
  <h1 style="font-size:2.2rem">Promociones</h1>
  @include('staff._nav')
  @if($errors->any())<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  <form method="POST" action="{{ route('admin.coupons.store') }}" class="panel" style="display:flex;gap:.6rem;align-items:end;flex-wrap:wrap;margin-bottom:1.5rem">
    @csrf
    <div><label for="code">Código</label><input type="text" id="code" name="code" required></div>
    <div><label for="percent">% descuento</label><input type="number" id="percent" name="percent" min="1" max="90" value="10" required></div>
    <button class="btn btn-red">Crear cupón</button>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>Código</th><th>Descuento</th><th>Estado</th><th></th></tr></thead>
    <tbody>@foreach($coupons as $c)
      <tr><td><b>{{ $c->code }}</b></td><td>{{ $c->percent }} %</td>
        <td><span class="status {{ $c->active ? 'entregado' : 'devuelto' }}">{{ $c->active ? 'Activo' : 'Inactivo' }}</span></td>
        <td><form method="POST" action="{{ route('admin.coupons.toggle', $c) }}">@csrf <button class="btn btn-sm btn-ghost">{{ $c->active ? 'Desactivar' : 'Activar' }}</button></form></td></tr>
    @endforeach</tbody>
  </table></div>
</section>
@endsection

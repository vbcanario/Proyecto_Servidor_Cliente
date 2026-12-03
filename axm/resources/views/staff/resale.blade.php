@extends('layouts.app')
@section('title', 'Tasaciones')
@section('content')
<section class="section">
  <h1 style="font-size:2.2rem">Tasaciones de reventa</h1>
  @include('staff._nav')
  @if($errors->any())<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>Cliente</th><th>Zapatilla</th><th>Estado</th><th>Extras</th><th>Valor</th><th>Resolución</th></tr></thead>
    <tbody>
    @foreach($requests as $r)
      <tr>
        <td>{{ $r->id }}</td><td>{{ $r->user->name }}</td>
        <td>{{ $r->brand }} {{ $r->model }}<br><span class="muted">EU {{ $r->size }} · demanda {{ $r->demand }}</span></td>
        <td>{{ $r->condition }}/10</td>
        <td>{{ $r->has_box ? 'Caja ' : '' }}{{ $r->has_accessories ? 'Accesorios ' : '' }}{{ $r->authenticity_proof ? 'Auténtica' : 'Sin prueba' }}</td>
        <td><b>{{ $r->estimate_min }}–{{ $r->estimate_max }} €</b></td>
        <td>
          @if($r->status === 'pendiente')
            <form method="POST" action="{{ route('staff.resale.decide', $r) }}">@csrf
              <input type="text" name="reason" placeholder="Motivo (si rechaza)" aria-label="Motivo">
              <button class="btn btn-sm" name="decision" value="aprobada">Aprobar</button>
              <button class="btn btn-sm btn-ghost" name="decision" value="rechazada">Rechazar</button>
            </form>
          @else
            <span class="status {{ $r->status }}">{{ $r->status }}</span> {{ $r->reason }}
          @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table></div>
</section>
@endsection

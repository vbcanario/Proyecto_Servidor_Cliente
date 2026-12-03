@extends('layouts.app')
@section('title', 'Reventa')
@section('content')
<section class="section">
  <span class="eyebrow">Compra y reventa</span>
  <h1 style="font-size:2.4rem">Vende tus zapatillas</h1>
  <p class="muted">Rellena los datos: la tasación se calcula en tiempo real y un empleado revisa la solicitud.</p>

  <div class="checkout-layout">
    <form method="POST" action="{{ route('resale.store') }}" id="resaleForm" novalidate data-validate>
      @csrf
      <div class="grid-2">
        <div class="field"><label for="brand">Marca</label><input type="text" id="brand" name="brand" value="{{ old('brand') }}" required></div>
        <div class="field"><label for="model">Modelo</label><input type="text" id="model" name="model" value="{{ old('model') }}" required></div>
      </div>
      <div class="grid-3">
        <div class="field"><label for="size">Talla EU</label><input type="number" id="size" name="size" min="30" max="50" value="{{ old('size', 42) }}" required></div>
        <div class="field"><label for="retail_price">Precio original (€)</label><input type="number" id="retail_price" name="retail_price" min="20" max="2000" value="{{ old('retail_price', 120) }}" required></div>
        <div class="field"><label for="demand">Demanda</label>
          <select id="demand" name="demand">
            @foreach(['baja', 'media', 'alta'] as $d)<option value="{{ $d }}" @selected(old('demand', 'media') === $d)>{{ ucfirst($d) }}</option>@endforeach
          </select>
        </div>
      </div>
      <div class="field">
        <label for="condition">Estado: <output id="condOut">{{ old('condition', 8) }}</output>/10</label>
        <input type="range" id="condition" name="condition" min="1" max="10" value="{{ old('condition', 8) }}" style="width:100%;accent-color:var(--red)">
      </div>
      <label class="check field"><input type="checkbox" name="has_box" value="1" @checked(old('has_box'))> Incluye caja original</label>
      <label class="check field"><input type="checkbox" name="has_accessories" value="1" @checked(old('has_accessories'))> Incluye accesorios</label>
      <label class="check field"><input type="checkbox" name="authenticity_proof" value="1" @checked(old('authenticity_proof'))> Tengo prueba de autenticidad</label>
      @if($errors->any())<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
      <button class="btn btn-red">Enviar para valoración</button>
    </form>

    <aside>
      <div class="estimate" id="estimateBox">
        <small>VALOR ESTIMADO</small>
        <strong id="estimateOut">—</strong>
        <span id="estimateMsg" style="font-size:.85rem;color:#c9c9cf">Calculando…</span>
      </div>
    </aside>
  </div>

  <h2 style="margin-top:3rem">Mis solicitudes</h2>
  @if($requests->isEmpty())
    <p class="muted">Todavía no has enviado ninguna.</p>
  @else
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>Zapatilla</th><th>Talla</th><th>Estado</th><th>Valor</th><th>Resolución</th></tr></thead>
    <tbody>
    @foreach($requests as $r)
      <tr><td>{{ $r->id }}</td><td>{{ $r->brand }} {{ $r->model }}</td><td>{{ $r->size }}</td>
        <td>{{ $r->condition }}/10</td><td>{{ $r->estimate_min }}–{{ $r->estimate_max }} €</td>
        <td><span class="status {{ $r->status }}">{{ $r->status }}</span> {{ $r->reason }}</td></tr>
    @endforeach
    </tbody>
  </table></div>
  @endif
</section>
@endsection

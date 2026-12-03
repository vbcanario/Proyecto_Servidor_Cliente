@extends('layouts.app')
@section('title', 'Inventario')
@section('content')
<section class="section">
  <h1 style="font-size:2.2rem">Inventario</h1>
  @include('staff._nav')
  <div class="toolbar">
    <label for="invFilter" class="sr-only" style="position:absolute;left:-999px">Filtrar</label>
    <input type="search" id="invFilter" placeholder="Filtrar por modelo…" style="max-width:320px">
    <label class="check"><input type="checkbox" id="onlyLow"> Solo stock bajo (≤ 3)</label>
  </div>
  <div class="table-wrap"><table id="invTable">
    <thead><tr><th>Producto</th><th>Talla</th><th>Color</th><th>Stock</th><th>Ajustar</th></tr></thead>
    <tbody>
    @foreach($products as $p) @foreach($p->variants as $v)
      <tr data-name="{{ strtolower($p->brand->name . ' ' . $p->name) }}" data-stock="{{ $v->stock }}">
        <td>{{ $p->brand->name }} {{ $p->name }}</td><td>{{ $v->size }}</td><td>{{ $v->color }}</td>
        <td class="{{ $v->stock <= 3 ? 'low-stock' : '' }}">{{ $v->stock }}</td>
        <td><form method="POST" action="{{ route('staff.inventory.update', $v) }}">@csrf
          <input type="number" name="stock" min="0" value="{{ $v->stock }}" aria-label="Stock" style="width:5rem">
          <button class="btn btn-sm">OK</button></form></td>
      </tr>
    @endforeach @endforeach
    </tbody>
  </table></div>
</section>
@endsection

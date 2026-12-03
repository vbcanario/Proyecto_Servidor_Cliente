@extends('layouts.app')
@section('title', 'Productos')
@section('content')
<section class="section">
  <h1 style="font-size:2.2rem">Panel de administración</h1>
  @include('staff._nav')
  <div class="toolbar"><h2 style="margin:0">Productos</h2><a class="btn btn-red btn-sm" href="{{ route('admin.products.create') }}">+ Nuevo producto</a></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Coste</th><th>Stock</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    @foreach($products as $p)
      <tr>
        <td><b>{{ $p->brand->name }}</b> {{ $p->name }}</td>
        <td>{{ $p->categoryLabel() }}</td>
        <td>{{ money($p->price) }}</td><td>{{ money($p->cost) }}</td>
        <td class="{{ $p->totalStock() <= 10 ? 'low-stock' : '' }}">{{ $p->totalStock() }}</td>
        <td><span class="status {{ $p->active ? 'entregado' : 'devuelto' }}">{{ $p->active ? 'Activo' : 'Inactivo' }}</span></td>
        <td>
          <a class="btn btn-sm btn-ghost" href="{{ route('admin.products.edit', $p) }}">Editar</a>
          @if($p->active)
          <form method="POST" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('¿Desactivar este producto?')">
            @csrf @method('DELETE') <button class="btn btn-sm btn-ghost">Desactivar</button>
          </form>
          @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table></div>
</section>
@endsection

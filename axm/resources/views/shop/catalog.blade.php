@extends('layouts.app')
@section('title', 'Catálogo')
@section('content')
<section class="section">
  <h1 style="font-size:2.4rem">Catálogo</h1>

  <div class="catalog">
    {{-- Filtros: se envían con GET, así la URL se puede compartir --}}
    <form class="filters" method="GET" action="{{ route('catalog') }}" id="filterForm">
      <div class="field">
        <label for="q">Buscar</label>
        <input type="search" id="q" name="q" value="{{ $filters['q'] }}" placeholder="Modelo o marca">
      </div>
      <fieldset>
        <legend>Marca</legend>
        @foreach($brands as $b)
          <label class="check"><input type="checkbox" name="brand[]" value="{{ $b->id }}" @checked(in_array($b->id, $filters['brand']))> {{ $b->name }}</label>
        @endforeach
      </fieldset>
      <div class="field">
        <label for="category">Categoría</label>
        <select id="category" name="category">
          <option value="">Todas</option>
          @foreach($categories as $key => $label)
            <option value="{{ $key }}" @selected($filters['category'] === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="grid-2">
        <div class="field">
          <label for="size">Talla</label>
          <select id="size" name="size">
            <option value="">Todas</option>
            @foreach($sizes as $s)<option value="{{ $s }}" @selected($filters["size"] === (int) $s)>{{ $s }}</option>@endforeach
          </select>
        </div>
        <div class="field">
          <label for="color">Color</label>
          <select id="color" name="color">
            <option value="">Todos</option>
            @foreach($colors as $c)<option value="{{ $c }}" @selected($filters['color'] === $c)>{{ $c }}</option>@endforeach
          </select>
        </div>
      </div>
      <div class="field">
        <label for="max_price">Precio máx.: <output id="priceOut">{{ $filters['max_price'] ?: 250 }}</output> €</label>
        <input type="range" id="max_price" name="max_price" min="50" max="250" step="10" value="{{ $filters['max_price'] ?: 250 }}" style="width:100%;accent-color:var(--red)">
      </div>
      <label class="check field"><input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock'])> Solo con stock</label>
      <button class="btn btn-red" style="width:100%">Aplicar filtros</button>
      <p style="margin:.8rem 0 0;text-align:center"><a href="{{ route('catalog') }}" class="red"><b>Quitar todos</b></a></p>
    </form>

    <div>
      <div class="toolbar">
        <span class="muted"><b>{{ $products->total() }}</b> productos</span>
        <form method="GET" action="{{ route('catalog') }}" id="sortForm">
          @foreach(request()->except(['sort', 'page']) as $k => $v)
            @foreach((array) $v as $vv)<input type="hidden" name="{{ is_array($v) ? $k.'[]' : $k }}" value="{{ $vv }}">@endforeach
          @endforeach
          <label for="sort" class="sr-only" style="position:absolute;left:-999px">Ordenar</label>
          <select id="sort" name="sort" style="width:auto">
            <option value="novedades" @selected($filters['sort'] === 'novedades')>Novedades</option>
            <option value="precio_asc" @selected($filters['sort'] === 'precio_asc')>Precio: menor a mayor</option>
            <option value="precio_desc" @selected($filters['sort'] === 'precio_desc')>Precio: mayor a menor</option>
            <option value="nombre" @selected($filters['sort'] === 'nombre')>Nombre A–Z</option>
          </select>
        </form>
      </div>

      {{-- Chips de filtros activos: los construye JavaScript a partir de la URL --}}
      <div class="chips" id="activeChips" data-brands='@json($brands->pluck("name", "id"))'></div>

      @if($products->isEmpty())
        <div class="panel"><b>Sin resultados.</b> Prueba a quitar algún filtro.</div>
      @else
        <div class="products">
          @foreach($products as $product) @include('shop._card') @endforeach
        </div>
        {{ $products->links() }}
      @endif
    </div>
  </div>
</section>
@endsection

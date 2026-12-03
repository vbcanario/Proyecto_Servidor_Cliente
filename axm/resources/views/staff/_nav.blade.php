<nav class="subnav" aria-label="Zona de personal">
  <a href="{{ route('staff.orders') }}" class="{{ request()->routeIs('staff.orders') ? 'active' : '' }}">Pedidos</a>
  <a href="{{ route('staff.inventory') }}" class="{{ request()->routeIs('staff.inventory') ? 'active' : '' }}">Inventario</a>
  <a href="{{ route('staff.resale') }}" class="{{ request()->routeIs('staff.resale') ? 'active' : '' }}">Tasaciones</a>
  @if(auth()->user()->hasRole('administrador'))
    <a href="{{ route('admin.products.index') }}">Productos</a>
    <a href="{{ route('admin.users') }}">Usuarios</a>
    <a href="{{ route('admin.coupons') }}">Cupones</a>
    <a href="{{ route('admin.system') }}">Sistema</a>
  @endif
</nav>

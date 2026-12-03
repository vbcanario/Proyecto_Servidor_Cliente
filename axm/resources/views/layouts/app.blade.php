<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="base-url" content="{{ rtrim(url("/"), "/") }}">
  <title>@yield('title', 'AXM · Stay ahead!') — AXM</title>
  <link rel="stylesheet" href="{{ asset('css/axm.css') }}">
</head>
<body class="@yield('body-class')">
  <a class="skip" href="#main">Saltar al contenido</a>
  <div class="topbar">Envío gratis desde {{ money(free_shipping_threshold()) }} · Devoluciones en 30 días</div>

  <header class="header">
    <div class="container">
      <a class="logo" href="{{ route('home') }}" aria-label="AXM, inicio">AX<span>M</span></a>
      <button class="btn btn-ghost btn-sm menu-toggle" id="menuToggle" aria-expanded="false" aria-controls="mainNav">Menú</button>
      <nav class="nav" id="mainNav" aria-label="Principal">
        <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog', 'product') ? 'active' : '' }}">Catálogo</a>
        <a href="{{ route('catalog', ['category' => 'edicion-limitada']) }}">Ediciones limitadas</a>
        @auth
          <a href="{{ route('resale.index') }}" class="{{ request()->routeIs('resale.*') ? 'active' : '' }}">Reventa</a>
          <a href="{{ route('account.orders') }}" class="{{ request()->routeIs('account.*') ? 'active' : '' }}">Mis pedidos</a>
          @if(auth()->user()->hasRole('empleado', 'administrador'))
            <a href="{{ route('staff.orders') }}" class="{{ request()->routeIs('staff.*') ? 'active' : '' }}">Personal</a>
          @endif
          @if(auth()->user()->hasRole('administrador'))
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
          @endif
          @if(auth()->user()->hasRole('socio', 'administrador'))
            <a href="{{ route('partners.dashboard') }}" class="{{ request()->routeIs('partners.*') ? 'active' : '' }}">Socios</a>
          @endif
        @endauth
      </nav>
      <div class="header-actions">
        <span id="favCount" class="muted" title="Favoritos" aria-live="polite">♥ 0</span>
        <a class="cart-link" href="{{ route('cart') }}">Carrito <span class="badge" id="cartBadge">{{ $cartCount }}</span></a>
        @auth
          <span class="role-tag">{{ auth()->user()->role }}</span>
          <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn btn-ghost btn-sm">Salir</button></form>
        @else
          <a class="btn btn-sm" href="{{ route('login') }}">Entrar</a>
        @endauth
      </div>
    </div>
  </header>

  <main id="main" class="container">
    @if(session('ok'))<div class="alert alert-ok" role="status">{{ session('ok') }}</div>@endif
    @if(session('error'))<div class="alert alert-error" role="alert">{{ session('error') }}</div>@endif
    @yield('content')
  </main>

  <footer class="footer">
    <div class="container">
      <div><b>AXM</b> · Stay ahead!<br>Proyecto de grupo DAW — Laravel + PHP + JavaScript.</div>
      <div>
        {{-- Datos guardados en la sesión por el middleware TrackVisit (usa $_SERVER y $_GET) --}}
        Páginas vistas en esta sesión: <b>{{ session('visits', 0) }}</b><br>
        @if(session('recent_pages'))
          Última: <code>{{ session('recent_pages')[0]['uri'] ?? '/' }}</code>
        @endif
      </div>
    </div>
  </footer>

  <div id="toasts" aria-live="polite"></div>
  <script src="{{ asset('js/axm.js') }}"></script>
  @stack('scripts')
</body>
</html>

@extends('layouts.app')
@section('title', 'Dashboard de socios')
@section('content')
<section class="section">
  <span class="eyebrow">Solo lectura</span>
  <h1 style="font-size:2.2rem">Dashboard para socios</h1>
  <div class="kpis">
    <div class="kpi"><small>Facturación</small><strong>{{ money($kpis['revenue']) }}</strong></div>
    <div class="kpi"><small>Beneficio</small><strong>{{ money($kpis['profit']) }}</strong></div>
    <div class="kpi"><small>Gastos (coste)</small><strong>{{ money($kpis['costs']) }}</strong></div>
    <div class="kpi"><small>Margen</small><strong>{{ number_format($kpis['margin'], 1, ',', '.') }} %</strong></div>
  </div>
  <div class="dash-grid">
    <div class="panel">
      <h3>Evolución mensual</h3>
      <canvas id="chart" aria-label="Gráfico de facturación y beneficio mensual" role="img"></canvas>
      <div class="legend"><span><i style="background:#0b0b0c"></i>Facturación</span><span><i style="background:#e10600"></i>Beneficio</span></div>
    </div>
    <div class="panel">
      <h3>Productos más vendidos</h3>
      <ul class="rank">
        @foreach($top as $t)<li><span>{{ $t['name'] }}</span><span>{{ $t['units'] }} uds.</span></li>@endforeach
      </ul>
      <p class="muted" style="margin-top:1rem">{{ $kpis['orders'] }} pedidos válidos · <span class="low-stock">{{ $kpis['low_stock'] }}</span> variantes con stock bajo.</p>
    </div>
  </div>
</section>
@endsection
@push('scripts')<script>window.AXM_DATA_URL = @json(route('partners.data'));</script>@endpush

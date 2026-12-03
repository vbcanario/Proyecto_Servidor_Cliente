@extends('layouts.app')
@section('title', 'Sistema')
@section('content')
<section class="section">
  <h1 style="font-size:2.2rem">Sistema y auditoría</h1>
  @include('staff._nav')
  <div class="dash-grid">
    <div class="panel">
      <h3>Variables globales de PHP</h3>
      <div class="table-wrap"><table><tbody>
        @foreach($globals as $k => $v)<tr><td><code>{{ $k }}</code></td><td style="word-break:break-all">{{ $v }}</td></tr>@endforeach
      </tbody></table></div>
      <h3 style="margin-top:1.2rem">Sesión actual</h3>
      <pre style="white-space:pre-wrap;background:var(--grey-1);padding:1rem;border-radius:8px;font-size:.8rem">{{ json_encode($session, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
    </div>
    <div class="panel">
      <h3>Acciones sensibles registradas</h3>
      <ul class="rank">
        @forelse($logs as $log)
          <li style="display:block"><b>{{ $log->action }}</b><br><span class="muted" style="font-weight:400">{{ $log->detail }} · {{ $log->user?->name ?? '—' }} · {{ $log->created_at->format('d/m H:i') }}</span></li>
        @empty
          <li>Sin registros todavía.</li>
        @endforelse
      </ul>
    </div>
  </div>
</section>
@endsection

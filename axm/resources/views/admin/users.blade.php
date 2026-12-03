@extends('layouts.app')
@section('title', 'Usuarios')
@section('content')
<section class="section">
  <h1 style="font-size:2.2rem">Usuarios y roles</h1>
  @include('staff._nav')
  <div class="table-wrap"><table>
    <thead><tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Cambiar rol</th></tr></thead>
    <tbody>
    @foreach($users as $u)
      <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td><span class="role-tag">{{ $u->role }}</span></td>
        <td><form method="POST" action="{{ route('admin.users.role', $u) }}">@csrf
          <select name="role" aria-label="Rol">@foreach($roles as $r)<option value="{{ $r }}" @selected($u->role === $r)>{{ $r }}</option>@endforeach</select>
          <button class="btn btn-sm">Guardar</button></form></td></tr>
    @endforeach
    </tbody>
  </table></div>
</section>
@endsection

@extends('layouts.app')
@section('title', 'Crear cuenta')
@section('content')
<div class="auth-card">
  <h2>Crear cuenta</h2>
  <form method="POST" action="{{ route('register') }}" novalidate data-validate>
    @csrf
    <div class="field">
      <label for="name">Nombre</label>
      <input type="text" id="name" name="name" value="{{ old('name') }}" required>
      @error('name')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="field">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" required>
      @error('email')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="field">
      <label for="password">Contraseña (mín. 8)</label>
      <input type="password" id="password" name="password" minlength="8" required>
      @error('password')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="field">
      <label for="password_confirmation">Repite la contraseña</label>
      <input type="password" id="password_confirmation" name="password_confirmation" required>
    </div>
    <button class="btn btn-red" style="width:100%">Crear cuenta</button>
  </form>
</div>
@endsection

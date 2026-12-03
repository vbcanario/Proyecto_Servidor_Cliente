@extends('layouts.app')
@section('title', 'Iniciar sesión')
@section('content')
<div class="auth-card">
  <h2>Entrar</h2>
  <form method="POST" action="{{ route('login') }}" novalidate data-validate>
    @csrf
    <div class="field">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
      @error('email')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="field">
      <label for="password">Contraseña</label>
      <input type="password" id="password" name="password" required autocomplete="current-password">
    </div>
    <label class="check field"><input type="checkbox" name="remember" value="1"> Recordarme</label>
    <button class="btn btn-red" style="width:100%">Entrar</button>
  </form>
  <p style="margin-top:1rem">¿Sin cuenta? <a href="{{ route('register') }}"><b>Regístrate</b></a></p>
  <div class="demo-box">
    <b>Cuentas de demostración</b> (contraseña <code>password</code>):<br>
    <code>cliente@axm.test</code> · <code>empleado@axm.test</code><br>
    <code>admin@axm.test</code> · <code>socio@axm.test</code>
  </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Registro')

@section('content')
<section class="auth-shell compact">
    <div class="auth-copy">
        <p class="eyebrow">Nuevo usuario</p>
        <h1>Crea tu acceso al Punto Saludable.</h1>
        <p>Los compradores pueden hacer pedidos. Los vendedores pueden administrar productos y estados.</p>
    </div>

    <form class="panel auth-card" method="POST" action="{{ route('register.store') }}">
        @csrf
        <h2>Registro</h2>
        <label>
            Nombre completo
            <input name="name" value="{{ old('name') }}" required>
        </label>
        <label>
            Correo
            <input name="email" type="email" value="{{ old('email') }}" required>
        </label>
        <label>
            Rol
            <select name="role" required>
                <option value="comprador" @selected(old('role') === 'comprador')>Comprador</option>
                <option value="vendedor" @selected(old('role') === 'vendedor')>Vendedor</option>
            </select>
        </label>
        <label>
            Contrasena
            <input name="password" type="password" minlength="8" required>
        </label>
        <label>
            Confirmar contrasena
            <input name="password_confirmation" type="password" minlength="8" required>
        </label>
        <button class="button primary" type="submit">Crear cuenta</button>
        <p class="muted">Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesion</a></p>
    </form>
</section>
@endsection

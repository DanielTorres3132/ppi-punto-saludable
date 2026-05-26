@extends('layouts.app')

@section('title', 'Iniciar sesion')

@section('content')
<section class="auth-shell">
    <div class="auth-copy">
        <p class="eyebrow">Proyecto integrador</p>
        <h1>Pedidos escolares sin filas largas.</h1>
        <p>Accede al catalogo del Punto Saludable, confirma tu pedido y elige pago en efectivo o por transferencia.</p>
    </div>

    <form class="panel auth-card" method="POST" action="{{ route('login.store') }}">
        @csrf
        <h2>Iniciar sesion</h2>
        <label>
            Correo
            <input name="email" type="email" value="{{ old('email') }}" required autofocus>
        </label>
        <label>
            Contrasena
            <input name="password" type="password" required>
        </label>
        <label class="check-row">
            <input name="remember" type="checkbox" value="1">
            Recordarme
        </label>
        <button class="button primary" type="submit">Entrar</button>
        <p class="muted">No tienes cuenta? <a href="{{ route('register') }}">Registrate</a></p>
    </form>
</section>
@endsection

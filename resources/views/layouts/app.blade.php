<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Punto Saludable')</title>
    <link rel="stylesheet" href="{{ asset('css/punto.css') }}">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">
            <span class="brand-mark">PS</span>
            <span>Punto Saludable</span>
        </a>

        @auth
            <nav class="nav">
                @if(auth()->user()->isStaff())
                    <a href="{{ route('admin.dashboard') }}">Panel</a>
                    <a href="{{ route('orders.index') }}">Pedidos</a>
                    <a href="{{ route('admin.reports') }}">Reportes</a>
                @else
                    <a href="{{ route('catalog.index') }}">Catalogo</a>
                    <a href="{{ route('cart.index') }}">Carrito</a>
                    <a href="{{ route('orders.index') }}">Mis pedidos</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="link-button" type="submit">Salir</button>
                </form>
            </nav>
        @endauth
    </header>

    <main class="page">
        @if(session('status'))
            <div class="alert success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>

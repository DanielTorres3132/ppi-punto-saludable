@extends('layouts.app')

@section('title', 'Catalogo')

@section('content')
<section class="section-head">
    <div>
        <p class="eyebrow">Catalogo disponible</p>
        <h1>Elige tu pedido para el descanso.</h1>
    </div>
    <a class="button secondary" href="{{ route('cart.index') }}">Ver carrito</a>
</section>

<form class="filters" method="GET" action="{{ route('catalog.index') }}">
    <a class="{{ blank($category) ? 'active' : '' }}" href="{{ route('catalog.index') }}">Todos</a>
    @foreach($categories as $item)
        <a class="{{ $category === $item ? 'active' : '' }}" href="{{ route('catalog.index', ['category' => $item]) }}">{{ $item }}</a>
    @endforeach
</form>

<section class="product-grid">
    @forelse($products as $product)
        <article class="product-card">
            <a href="{{ route('catalog.show', $product) }}">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            </a>
            <div class="product-body">
                <span class="tag">{{ $product->category }}</span>
                <h2>{{ $product->name }}</h2>
                <p>{{ $product->description }}</p>
                <div class="product-meta">
                    <strong>${{ number_format($product->price, 0, ',', '.') }}</strong>
                    <span>{{ $product->stock }} disponibles</span>
                </div>
                <form method="POST" action="{{ route('cart.add', $product) }}" class="inline-form">
                    @csrf
                    <input class="qty" name="quantity" type="number" value="1" min="1" max="{{ $product->stock }}">
                    <button class="button primary" type="submit">Agregar</button>
                </form>
            </div>
        </article>
    @empty
        <div class="empty-state">No hay productos disponibles en esta categoria.</div>
    @endforelse
</section>
@endsection

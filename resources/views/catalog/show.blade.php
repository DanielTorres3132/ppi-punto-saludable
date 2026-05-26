@extends('layouts.app')

@section('title', $product->name)

@section('content')
<section class="detail-layout">
    <img class="detail-image" src="{{ $product->image_url }}" alt="{{ $product->name }}">
    <div class="panel detail-panel">
        <a class="back-link" href="{{ route('catalog.index') }}">Volver al catalogo</a>
        <span class="tag">{{ $product->category }}</span>
        <h1>{{ $product->name }}</h1>
        <p>{{ $product->description }}</p>
        <dl class="facts">
            <div>
                <dt>Precio</dt>
                <dd>${{ number_format($product->price, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt>Inventario</dt>
                <dd>{{ $product->stock }} unidades</dd>
            </div>
            <div>
                <dt>Pago</dt>
                <dd>Efectivo o transferencia</dd>
            </div>
        </dl>
        <form method="POST" action="{{ route('cart.add', $product) }}" class="inline-form wide">
            @csrf
            <input class="qty" name="quantity" type="number" value="1" min="1" max="{{ $product->stock }}">
            <button class="button primary" type="submit">Agregar al carrito</button>
        </form>
    </div>
</section>
@endsection

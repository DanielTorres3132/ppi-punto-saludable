@extends('layouts.app')

@section('title', 'Carrito')

@section('content')
<section class="section-head">
    <div>
        <p class="eyebrow">Carrito de compras</p>
        <h1>Revisa cantidades antes de finalizar.</h1>
    </div>
    <a class="button secondary" href="{{ route('catalog.index') }}">Seguir comprando</a>
</section>

@if($items->isEmpty())
    <div class="empty-state">Tu carrito esta vacio.</div>
@else
    <form method="POST" action="{{ route('cart.update') }}" class="panel table-panel">
        @csrf
        @method('PATCH')
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item['product']->name }}</strong>
                            <span>{{ $item['product']->category }}</span>
                        </td>
                        <td>
                            <input class="qty" name="quantities[{{ $item['product']->id }}]" type="number" value="{{ $item['quantity'] }}" min="0" max="{{ $item['product']->stock }}">
                        </td>
                        <td>${{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                        <td class="right">
                            <button class="link-button danger" formaction="{{ route('cart.remove', $item['product']) }}" formmethod="POST" name="_method" value="DELETE">Quitar</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="summary-row">
            <strong>Total: ${{ number_format($total, 0, ',', '.') }}</strong>
            <div class="actions">
                <button class="button secondary" type="submit">Actualizar</button>
                <a class="button primary" href="{{ route('cart.checkout') }}">Finalizar pedido</a>
            </div>
        </div>
    </form>
@endif
@endsection

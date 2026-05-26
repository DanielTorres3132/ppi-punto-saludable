@extends('layouts.app')

@section('title', 'Finalizar pedido')

@section('content')
<section class="checkout-layout">
    <form class="panel checkout-card" method="POST" action="{{ route('orders.store') }}">
        @csrf
        <p class="eyebrow">Finalizacion</p>
        <h1>Confirma el metodo de pago.</h1>

        <div class="payment-options">
            <label>
                <input type="radio" name="payment_method" value="efectivo" checked>
                <span>
                    <strong>Efectivo</strong>
                    <small>Se paga al reclamar el pedido.</small>
                </span>
            </label>
            <label>
                <input type="radio" name="payment_method" value="transferencia">
                <span>
                    <strong>Transferencia</strong>
                    <small>Queda reportada para verificacion del vendedor.</small>
                </span>
            </label>
        </div>

        <label>
            Indicaciones de entrega
            <textarea name="delivery_notes" rows="4" placeholder="Ej: entregar en descanso de las 10:00"></textarea>
        </label>

        <button class="button primary" type="submit">Confirmar pedido</button>
    </form>

    <aside class="panel order-summary">
        <h2>Resumen</h2>
        @foreach($items as $item)
            <div class="summary-item">
                <span>{{ $item['quantity'] }} x {{ $item['product']->name }}</span>
                <strong>${{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
            </div>
        @endforeach
        <div class="summary-total">
            <span>Total</span>
            <strong>${{ number_format($total, 0, ',', '.') }}</strong>
        </div>
    </aside>
</section>
@endsection

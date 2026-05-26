@extends('layouts.app')

@section('title', 'Pedido ' . $order->code)

@section('content')
<section class="section-head">
    <div>
        <p class="eyebrow">Pedido {{ $order->code }}</p>
        <h1>{{ str_replace('_', ' ', ucfirst($order->status)) }}</h1>
    </div>
    <a class="button secondary" href="{{ route('orders.index') }}">Volver</a>
</section>

<section class="checkout-layout">
    <div class="panel table-panel">
        <h2>Productos</h2>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <aside class="panel order-summary">
        <h2>Datos del pedido</h2>
        <div class="summary-item"><span>Cliente</span><strong>{{ $order->user->name }}</strong></div>
        <div class="summary-item"><span>Metodo</span><strong>{{ ucfirst($order->payment_method) }}</strong></div>
        <div class="summary-item"><span>Pago</span><strong>{{ $order->payment_status }}</strong></div>
        <div class="summary-item"><span>Notas</span><strong>{{ $order->delivery_notes ?: 'Sin notas' }}</strong></div>
        <div class="summary-total"><span>Total</span><strong>${{ number_format($order->total, 0, ',', '.') }}</strong></div>

        @if(auth()->user()->isStaff())
            <form method="POST" action="{{ route('orders.status', $order) }}" class="stacked-form">
                @csrf
                @method('PATCH')
                <label>
                    Estado
                    <select name="status">
                        @foreach(['pendiente', 'en_preparacion', 'listo', 'entregado', 'cancelado'] as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="button primary" type="submit">Actualizar estado</button>
            </form>

            <form method="POST" action="{{ route('orders.payment', $order) }}" class="stacked-form">
                @csrf
                @method('PATCH')
                <label>
                    Pago
                    <select name="payment_status">
                        @foreach(['pendiente', 'reportado', 'pagado', 'rechazado'] as $status)
                            <option value="{{ $status }}" @selected($order->payment_status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="button secondary" type="submit">Actualizar pago</button>
            </form>
        @endif
    </aside>
</section>
@endsection

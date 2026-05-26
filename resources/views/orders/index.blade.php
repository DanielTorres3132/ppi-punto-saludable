@extends('layouts.app')

@section('title', 'Pedidos')

@section('content')
<section class="section-head">
    <div>
        <p class="eyebrow">Seguimiento</p>
        <h1>{{ auth()->user()->isStaff() ? 'Pedidos recibidos' : 'Mis pedidos' }}</h1>
    </div>
    @if(! auth()->user()->isStaff())
        <a class="button secondary" href="{{ route('catalog.index') }}">Nuevo pedido</a>
    @endif
</section>

<section class="panel table-panel">
    <table>
        <thead>
            <tr>
                <th>Codigo</th>
                <th>Cliente</th>
                <th>Pago</th>
                <th>Estado</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td><strong>{{ $order->code }}</strong></td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ ucfirst($order->payment_method) }} / {{ $order->payment_status }}</td>
                    <td><span class="status">{{ str_replace('_', ' ', $order->status) }}</span></td>
                    <td>${{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="right"><a class="button small" href="{{ route('orders.show', $order) }}">Ver</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay pedidos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $orders->links() }}
</section>
@endsection

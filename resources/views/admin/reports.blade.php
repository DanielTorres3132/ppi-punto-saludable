@extends('layouts.app')

@section('title', 'Reportes')

@section('content')
<section class="section-head">
    <div>
        <p class="eyebrow">Reporte de ventas</p>
        <h1>Consulta ventas por rango de fechas.</h1>
    </div>
    <a class="button secondary" href="{{ route('admin.dashboard') }}">Volver al panel</a>
</section>

<form class="panel report-filter" method="GET" action="{{ route('admin.reports') }}">
    <label>Desde<input name="from" type="date" value="{{ $from }}"></label>
    <label>Hasta<input name="to" type="date" value="{{ $to }}"></label>
    <button class="button primary" type="submit">Generar</button>
</form>

<section class="stats-grid">
    <div class="stat">
        <span>Total vendido</span>
        <strong>${{ number_format($totalSales, 0, ',', '.') }}</strong>
    </div>
    <div class="stat">
        <span>Pedidos</span>
        <strong>{{ $orders->count() }}</strong>
    </div>
    <div class="stat">
        <span>Promedio</span>
        <strong>${{ number_format($orders->count() ? $totalSales / $orders->count() : 0, 0, ',', '.') }}</strong>
    </div>
</section>

<section class="admin-grid">
    <div class="panel table-panel">
        <h2>Productos mas vendidos</h2>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Unidades</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topProducts as $product)
                    <tr>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->units }}</td>
                        <td>${{ number_format($product->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">No hay ventas para este rango.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel table-panel">
        <h2>Pedidos del periodo</h2>
        <table>
            <thead>
                <tr>
                    <th>Codigo</th>
                    <th>Estado</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->code }}</td>
                        <td>{{ str_replace('_', ' ', $order->status) }}</td>
                        <td>${{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">Sin pedidos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

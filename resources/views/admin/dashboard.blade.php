@extends('layouts.app')

@section('title', 'Panel administrativo')

@section('content')
<section class="section-head">
    <div>
        <p class="eyebrow">Panel del vendedor</p>
        <h1>Pedidos, inventario y ventas del dia.</h1>
    </div>
    <a class="button secondary" href="{{ route('admin.reports') }}">Ver reportes</a>
</section>

<section class="stats-grid">
    <div class="stat">
        <span>Pedidos activos</span>
        <strong>{{ $pendingOrders }}</strong>
    </div>
    <div class="stat">
        <span>Ventas hoy</span>
        <strong>${{ number_format($todaySales, 0, ',', '.') }}</strong>
    </div>
    <div class="stat">
        <span>Bajo stock</span>
        <strong>{{ $lowStock }}</strong>
    </div>
</section>

<section class="admin-grid">
    <div class="panel">
        <h2>Nuevo producto</h2>
        <form method="POST" action="{{ route('admin.products.store') }}" class="stacked-form">
            @csrf
            <label>Nombre<input name="name" required></label>
            <label>Categoria<input name="category" required></label>
            <label>Precio<input name="price" type="number" min="0" step="100" required></label>
            <label>Stock<input name="stock" type="number" min="0" required></label>
            <label>Imagen URL<input name="image_url" type="url"></label>
            <label>Descripcion<textarea name="description" rows="3"></textarea></label>
            <label class="check-row"><input name="available" type="checkbox" value="1" checked> Disponible</label>
            <button class="button primary" type="submit">Guardar producto</button>
        </form>
    </div>

    <div class="panel">
        <h2>Notificaciones</h2>
        <div class="notification-list">
            @forelse($notifications as $notification)
                <p>{{ $notification->message }} <span>{{ $notification->created_at->diffForHumans() }}</span></p>
            @empty
                <p class="muted">Sin notificaciones recientes.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="panel table-panel">
    <h2>Inventario</h2>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Categoria</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Activo</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <form method="POST" action="{{ route('admin.products.update', $product) }}">
                        @csrf
                        @method('PATCH')
                        <td><input name="name" value="{{ $product->name }}" required></td>
                        <td><input name="category" value="{{ $product->category }}" required></td>
                        <td><input name="price" type="number" min="0" step="100" value="{{ $product->price }}" required></td>
                        <td><input name="stock" type="number" min="0" value="{{ $product->stock }}" required></td>
                        <td>
                            <input type="hidden" name="available" value="0">
                            <input name="available" type="checkbox" value="1" @checked($product->available)>
                            <input name="description" type="hidden" value="{{ $product->description }}">
                            <input name="image_url" type="hidden" value="{{ $product->image_url }}">
                        </td>
                        <td class="right actions-inline">
                            <button class="button small" type="submit">Guardar</button>
                    </form>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}">
                        @csrf
                        @method('DELETE')
                            <button class="link-button danger" type="submit">Agotar</button>
                    </form>
                        </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>

<section class="panel table-panel">
    <h2>Ultimos pedidos</h2>
    <table>
        <thead>
            <tr>
                <th>Codigo</th>
                <th>Cliente</th>
                <th>Estado</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->code }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td><span class="status">{{ str_replace('_', ' ', $order->status) }}</span></td>
                    <td>${{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="right"><a class="button small" href="{{ route('orders.show', $order) }}">Gestionar</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endsection

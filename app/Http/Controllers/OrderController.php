<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $query = Order::query()->with('items', 'user')->latest();

        if (! auth()->user()->isStaff()) {
            $query->where('user_id', auth()->id());
        }

        return view('orders.index', [
            'orders' => $query->paginate(12),
        ]);
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);

        return view('orders.show', [
            'order' => $order->load('items.product', 'user'),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_unless(auth()->user()->isStaff(), 403);

        $data = $request->validate([
            'status' => ['required', 'in:pendiente,en_preparacion,listo,entregado,cancelado'],
        ]);

        $order->update($data);

        AppNotification::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'message' => "Tu pedido {$order->code} cambio a: ".str_replace('_', ' ', $order->status).'.',
        ]);

        return back()->with('status', 'Estado del pedido actualizado.');
    }

    public function updatePayment(Request $request, Order $order)
    {
        abort_unless(auth()->user()->isStaff(), 403);

        $data = $request->validate([
            'payment_status' => ['required', 'in:pendiente,reportado,pagado,rechazado'],
        ]);

        $order->update([
            'payment_status' => $data['payment_status'],
            'paid_at' => $data['payment_status'] === 'pagado' ? now() : null,
        ]);

        AppNotification::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'message' => "El pago de tu pedido {$order->code} esta {$order->payment_status}.",
        ]);

        return back()->with('status', 'Pago actualizado.');
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless(auth()->user()->isStaff() || $order->user_id === auth()->id(), 403);
    }
}

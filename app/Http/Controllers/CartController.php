<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        return view('cart.index', [
            'items' => $this->cartItems(),
            'total' => $this->cartTotal(),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        if (! $product->is_in_stock) {
            return back()->withErrors('El producto no esta disponible.');
        }

        $cart = session('cart', []);
        $current = $cart[$product->id] ?? 0;
        $cart[$product->id] = min($product->stock, $current + $data['quantity']);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('status', 'Producto agregado al carrito.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'quantities' => ['array'],
            'quantities.*' => ['integer', 'min:0', 'max:20'],
        ]);

        $cart = [];
        foreach (($data['quantities'] ?? []) as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product && $quantity > 0 && $product->is_in_stock) {
                $cart[$product->id] = min($product->stock, $quantity);
            }
        }

        session(['cart' => $cart]);

        return back()->with('status', 'Carrito actualizado.');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('status', 'Producto retirado.');
    }

    public function checkout()
    {
        $items = $this->cartItems();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors('Agrega productos antes de finalizar.');
        }

        return view('cart.checkout', [
            'items' => $items,
            'total' => $this->cartTotal(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'payment_method' => ['required', 'in:efectivo,transferencia'],
            'delivery_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $items = $this->cartItems();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors('El carrito esta vacio.');
        }

        $order = DB::transaction(function () use ($items, $data) {
            foreach ($items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product']->id);
                if (! $product->available || $product->stock < $item['quantity']) {
                    abort(422, "No hay stock suficiente para {$product->name}.");
                }
            }

            $paymentStatus = $data['payment_method'] === 'transferencia'
                ? 'reportado'
                : 'pendiente';

            $order = Order::create([
                'user_id' => auth()->id(),
                'code' => 'PS-'.now()->format('ymdHis').'-'.auth()->id(),
                'total' => $this->cartTotal(),
                'payment_method' => $data['payment_method'],
                'payment_status' => $paymentStatus,
                'status' => 'pendiente',
                'delivery_notes' => $data['delivery_notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product']->id);
                $product->decrement('stock', $item['quantity']);
                if ($product->fresh()->stock === 0) {
                    $product->update(['available' => false]);
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            User::query()
                ->whereIn('role', ['vendedor', 'admin'])
                ->get()
                ->each(fn ($user) => AppNotification::create([
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'message' => "Nuevo pedido {$order->code} pendiente por preparar.",
                ]));

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('status', 'Pedido registrado correctamente.');
    }

    private function cartItems()
    {
        $cart = session('cart', []);
        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)
            ->map(function ($quantity, $productId) use ($products) {
                $product = $products->get((int) $productId);
                if (! $product) {
                    return null;
                }

                return [
                    'product' => $product,
                    'quantity' => (int) $quantity,
                    'subtotal' => (float) $product->price * (int) $quantity,
                ];
            })
            ->filter()
            ->values();
    }

    private function cartTotal(): float
    {
        return $this->cartItems()->sum('subtotal');
    }
}

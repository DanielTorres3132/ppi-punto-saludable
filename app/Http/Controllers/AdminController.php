<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $this->ensureStaff();

        return view('admin.dashboard', [
            'products' => Product::query()->orderBy('category')->orderBy('name')->get(),
            'orders' => Order::query()->with('user', 'items')->latest()->limit(10)->get(),
            'pendingOrders' => Order::query()->whereIn('status', ['pendiente', 'en_preparacion'])->count(),
            'todaySales' => Order::query()->whereDate('created_at', today())->where('status', '!=', 'cancelado')->sum('total'),
            'lowStock' => Product::query()->where('stock', '<=', 5)->count(),
            'notifications' => AppNotification::query()
                ->where('user_id', auth()->id())
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }

    public function storeProduct(Request $request)
    {
        $this->ensureStaff();

        Product::create($this->validateProduct($request));

        return back()->with('status', 'Producto creado.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $this->ensureStaff();

        $product->update($this->validateProduct($request));

        return back()->with('status', 'Producto actualizado.');
    }

    public function destroyProduct(Product $product)
    {
        $this->ensureStaff();

        $product->update(['available' => false, 'stock' => 0]);

        return back()->with('status', 'Producto marcado como agotado.');
    }

    public function reports(Request $request)
    {
        $this->ensureStaff();

        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now();

        $orders = Order::query()
            ->with('items')
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->where('status', '!=', 'cancelado')
            ->latest()
            ->get();

        $topProducts = DB::table('order_items')
            ->select('product_name', DB::raw('SUM(quantity) as units'), DB::raw('SUM(subtotal) as total'))
            ->whereIn('order_id', $orders->pluck('id'))
            ->groupBy('product_name')
            ->orderByDesc('units')
            ->limit(8)
            ->get();

        return view('admin.reports', [
            'orders' => $orders,
            'topProducts' => $topProducts,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'totalSales' => $orders->sum('total'),
        ]);
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:800'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'available' => ['sometimes', 'boolean'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ]) + ['available' => false];
    }

    private function ensureStaff(): void
    {
        abort_unless(auth()->user()->isStaff(), 403);
    }
}

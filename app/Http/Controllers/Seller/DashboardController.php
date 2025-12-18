<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = Auth::user();
        $store = $user->store;

        // Kalau belum punya toko, lempar dulu
        if (! $store) {
            return redirect()
                ->route('store.create')
                ->with('info', 'Kamu belum memiliki toko. Buka toko dulu sebelum masuk dashboard seller.');
        }

        $storeId      = $store->id;
        $paidStatuses = [Order::STATUS_PAID, Order::STATUS_COMPLETED];

        /*
        |------------------------------------------------------------------
        | KARTU STATISTIK ATAS
        |------------------------------------------------------------------
        */

        // Semua order yang sudah dibayar / selesai dan terkait toko ini
        $ordersQuery = Order::forStore($storeId)
            ->whereIn('status', $paidStatuses);

        // Total transaksi (jumlah order)
        $totalTransactions = (clone $ordersQuery)->count();

        // Total unit terjual (sum qty dari order_items)
        $totalSold = (clone $ordersQuery)
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->sum('order_items.qty');

        // Total penghasilan (sum subtotal order_items)
        $totalRevenue = (clone $ordersQuery)
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->sum('order_items.subtotal');

        // Placeholder rating (kalau belum ada tabel review)
        $avgRating = null;

        /*
        |------------------------------------------------------------------
        | GRAFIK PENJUALAN 7 HARI TERAKHIR
        |------------------------------------------------------------------
        */

        $startDate = now()->subDays(6)->startOfDay();

        $rawSales = (clone $ordersQuery)
            ->where('orders.created_at', '>=', $startDate)
            ->selectRaw('DATE(orders.created_at) as day, SUM(orders.total_price) as total_sales')
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total_sales', 'day');   // ['2025-11-23' => 120000, ...]

        $salesChartLabels = [];
        $salesChartValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $day     = now()->subDays($i);
            $dateKey = $day->toDateString();

            $salesChartLabels[] = $day->format('d M');
            $salesChartValues[] = (int) ($rawSales[$dateKey] ?? 0);
        }

        /*
        |------------------------------------------------------------------
        | PRODUK TERLARIS (TOP 3)
        |------------------------------------------------------------------
        | PENTING: jangan pakai products.* supaya nggak tabrakan
        | dengan ONLY_FULL_GROUP_BY.
        */

        $bestSellers = Product::query()
            ->join('order_items', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('products.store_id', $storeId)
            ->whereIn('orders.status', $paidStatuses)
            ->selectRaw('
                products.id,
                products.name,
                products.price,
                SUM(order_items.qty) AS total_sold
            ')
            ->groupBy('products.id', 'products.name', 'products.price')
            ->orderByDesc('total_sold')
            ->limit(3)
            ->get();

        /*
        |------------------------------------------------------------------
        | PESANAN TERBARU
        |------------------------------------------------------------------
        */

        $recentOrders = Order::forStore($storeId)
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard', [
            'store'             => $store,
            'totalSold'         => $totalSold,
            'totalTransactions' => $totalTransactions,
            'totalRevenue'      => $totalRevenue,
            'avgRating'         => $avgRating,
            'salesChartLabels'  => $salesChartLabels,
            'salesChartValues'  => $salesChartValues,
            'bestSellers'       => $bestSellers,
            'recentOrders'      => $recentOrders,
        ]);
    }
}

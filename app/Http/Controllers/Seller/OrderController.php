<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Halaman daftar pesanan milik toko seller.
     */
    public function index(Request $request)
    {
        $user  = $request->user();
        $store = $user->store;

        abort_if(! $store, 403, 'Kamu belum punya toko.');

        $search = $request->get('q');
        $sort   = $request->get('sort', 'latest'); // latest | oldest

        /**
         * Base query: semua order yang di dalamnya ada item
         * dengan product.store_id = id toko ini.
         */
        $baseQuery = Order::with(['user', 'items.product'])
            ->whereHas('items.product', function ($q) use ($store) {
                $q->where('store_id', $store->id);
            });

        // ====== LIST UTAMA ======
        $query = clone $baseQuery;

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('items.product', function ($p) use ($search) {
                      $p->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($sort === 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
            $sort = 'latest';
        }

        $orders = $query->paginate(10)->withQueryString();

        // ====== STATISTIK KOTAK ATAS ======
        // Sesuaikan kalau nama status di DB berbeda
        $stats = [
            'new'        => (clone $baseQuery)->where('status', 'pending')->count(),
            'processing' => (clone $baseQuery)->where('status', 'processing')->count(),
            'shipped'    => (clone $baseQuery)->where('status', 'shipped')->count(),
            'completed'  => (clone $baseQuery)->where('status', 'completed')->count(),
            'cancelled'  => (clone $baseQuery)->where('status', 'cancelled')->count(),
        ];

        return view('seller.orders.index', [
            'store'  => $store,
            'orders' => $orders,
            'stats'  => $stats,
            'sort'   => $sort,
            'search' => $search,
        ]);
    }

    /**
     * Update status pesanan dari dropdown di tabel seller.
     *
     * Route: PATCH seller/orders/{order}/status
     * Name : seller.orders.updateStatus
     */
    public function updateStatus(Request $request, Order $order)
    {
        $user  = $request->user();
        $store = $user->store;

        abort_if(! $store, 403, 'Kamu belum punya toko.');

        // =============================
        // Cek status toko dulu
        // =============================
        // Sesuaikan dengan value di kolom: 'buka'/'tutup' atau 'open'/'closed'
        $isClosed = in_array($store->status, ['tutup', 'closed']);

        if ($isClosed) {
            $message = 'Toko masih tutup. Buka toko terlebih dahulu untuk mengubah status pesanan.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 403);
            }

            return back()->with('error', $message);
        }

        // Pastikan order ini memang milik toko tersebut
        $belongsToStore = $order->items()
            ->whereHas('product', function ($q) use ($store) {
                $q->where('store_id', $store->id);
            })
            ->exists();

        abort_if(! $belongsToStore, 403, 'Pesanan ini tidak terkait dengan toko kamu.');

        // Validasi status yang dikirim dari dropdown
        // Tambah 'completed' untuk pesanan selesai
        $data = $request->validate([
            'status' => 'required|string|in:pending,processing,shipped,completed,cancelled',
        ]);

        $oldStatus     = $order->status;
        $order->status = $data['status'];
        $order->save();

        // Kalau suatu saat mau pakai Ajax, bisa gunakan expectsJson()
        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Status pesanan berhasil diperbarui.',
                'oldStatus'  => $oldStatus,
                'newStatus'  => $order->status,
                'order_id'   => $order->id,
            ]);
        }

        return back()->with('status', 'Status pesanan berhasil diperbarui.');
    }
}

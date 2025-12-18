<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function __construct()
    {
        // pastikan hanya user login yang bisa akses
        $this->middleware('auth');
    }

    /**
     * List pesanan milik user login + filter status.
     * Route: GET /orders  (orders.index.buyer)
     * Query: ?status=pending|paid|processing|shipping|completed|cancelled|all
     */
    public function index(Request $request): View
    {
        $user   = $request->user();
        $status = $request->query('status'); // optional

        // daftar status yang valid (buat tab di view)
        $statusOptions = ['pending', 'paid', 'processing', 'shipping', 'completed', 'cancelled'];

        $query = Order::query()
            ->where('user_id', $user->id)
            ->with(['items.product.store'])   // untuk tampilan list
            ->latest();

        // filter status kalau dipilih (dan bukan "all")
        if ($status && $status !== 'all' && in_array($status, $statusOptions, true)) {
            $query->where('status', $status);
        } else {
            // biar konsisten ke view (statusFilter = null artinya "Semua")
            $status = null;
        }

        $orders = $query
            ->paginate(5)   // <== dibatesin 5 per halaman
            ->withQueryString();

        // hitung jumlah pesanan per status (buat badge di tab/filter)
        $statusCounts = Order::selectRaw('status, COUNT(*) as total')
            ->where('user_id', $user->id)
            ->whereIn('status', $statusOptions)
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // total pesanan & total belanja (opsional, bisa dipakai di hero/statistik)
        $summaryTotalOrders = Order::where('user_id', $user->id)->count();
        $summaryTotalSpent  = Order::where('user_id', $user->id)->sum('total_price');

        return view('buyer.orders.index', [
            'orders'             => $orders,
            'statusFilter'       => $status,         // null = semua
            'statusOptions'      => $statusOptions,  // referensi di view (kalau mau dipakai)
            'statusCounts'       => $statusCounts,   // buat badge jumlah per status
            'summaryTotalOrders' => $summaryTotalOrders,
            'summaryTotalSpent'  => $summaryTotalSpent,
        ]);
    }

    /**
     * Detail satu pesanan.
     * Route: GET /orders/{order} (orders.show.buyer)
     */
    public function show(Request $request, Order $order): View
    {
        $this->ensureUserOwnsOrder($order);

        // pastikan relasi ke-load, tapi tidak overwrite kalau sudah ke-load
        $order->loadMissing(['items.product.store', 'transactions']);

        return view('buyer.orders.show', compact('order'));
    }

    /**
     * Dummy Pay: set transaksi & order menjadi "paid"
     * Route: PATCH /orders/{order}/pay (orders.pay.buyer)
     *
     * Catatan:
     * Sekarang tombol "Bayar" di halaman Pesanan sudah diarahkan ke route
     * checkout.payment, jadi method ini hanya kepakai kalau masih ada
     * alur lain yang manggil orders.pay.buyer.
     */
    public function pay(Request $request, Order $order): RedirectResponse
    {
        $this->ensureUserOwnsOrder($order);

        // tidak perlu bayar jika status sudah final
        if (in_array($order->status, ['paid', 'completed', 'cancelled'], true)) {
            return back()->with('error', 'Pesanan tidak dapat dibayar lagi.');
        }

        // buat transaksi kalau belum ada
        $transaction = $order->transactions()->first();
        if (! $transaction) {
            $transaction = $order->transactions()->create([
                'amount'   => $order->total_price ?? 0,
                'status'   => 'pending',
                'provider' => 'dummy',
                'ref_code' => 'TRX-DMY-' . Str::upper(Str::random(8)),
            ]);
        }

        // tandai transaksi & order sebagai paid
        $transaction->update([
            'status'   => 'paid',
            'provider' => 'dummy',
        ]);

        $order->update([
            'status' => 'paid',
        ]);

        return redirect()
            ->route('orders.show.buyer', $order)
            ->with('success', 'Pembayaran dummy berhasil. Status pesanan sudah menjadi PAID.');
    }

    /**
     * Hapus pesanan dari riwayat user.
     * Route: DELETE /orders/{order} (orders.destroy.buyer)
     *
     * Catatan:
     * Di sini contoh aturan: hanya boleh hapus jika pesanan sudah
     * SELESAI atau DIBATALKAN.
     */
    public function destroy(Request $request, Order $order): RedirectResponse
    {
        $this->ensureUserOwnsOrder($order);

        if (! in_array($order->status, ['completed', 'cancelled'], true)) {
            return back()->with(
                'error',
                'Pesanan hanya bisa dihapus jika sudah selesai atau dibatalkan.'
            );
        }

        $order->delete();

        return redirect()
            ->route('orders.index.buyer')
            ->with('success', 'Pesanan berhasil dihapus dari riwayat.');
    }

    /**
     * Helper: pastikan order milik user login.
     */
    protected function ensureUserOwnsOrder(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403);
    }
}

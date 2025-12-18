<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Halaman checkout (step 2).
     */
    public function create(Request $request)
    {
        $user = $request->user();

        // Ambil semua item di cart user yang produknya masih ada
        $items = CartItem::with('product.store')
            ->where('user_id', $user->id)
            ->get()
            ->filter(fn (CartItem $ci) => $ci->product !== null);

        // Untuk sekarang ongkir 0 (ambil di kampus / sekitar kampus)
        $shipping = 0;

        return view('checkout.create', [
            'items'    => $items,
            'shipping' => $shipping,
        ]);
    }

    /**
     * Proses "Buat pesanan sekarang".
     * Step 2 -> bikin Order, lalu arahkan ke halaman Pembayaran (step 3).
     */
    public function store(Request $request)
    {
        $user = $request->user();

        // 1) Validasi input dari form
        $data = $request->validate([
            'items'            => 'required|array|min:1',
            'items.*'          => 'integer|exists:cart_items,id',
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:50',
            'customer_email'   => 'nullable|email|max:255',
            'shipping_address' => 'nullable|string|max:255', // lokasi / gedung di kampus
            'shipping_note'    => 'nullable|string|max:500',
            'payment_method'   => 'required|in:qris,cod',     // HANYA QRIS / COD
        ]);

        // 2) Ambil cart items yang dipilih
        $cartItems = CartItem::with('product.store')
            ->where('user_id', $user->id)
            ->whereIn('id', $data['items'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('checkout.create')
                ->withInput()
                ->with('error', 'Tidak ada item yang bisa diproses. Silakan cek ulang keranjangmu.');
        }

        // Untuk sekarang, paksa 1 toko per checkout
        $storeIds = $cartItems->pluck('product.store_id')->unique()->values();

        if ($storeIds->count() > 1) {
            return redirect()
                ->route('checkout.create')
                ->withInput()
                ->with('error', 'Checkout hanya bisa untuk 1 toko dalam sekali pesanan. Pisahkan pesanan per toko.');
        }

        $storeId = $storeIds->first();

        // 3) Hitung subtotal + cek stok & ketersediaan
        $subtotal = 0;

        foreach ($cartItems as $ci) {
            $product = $ci->product;

            if (! $product || ! $product->isAvailable()) {
                return redirect()
                    ->route('checkout.create')
                    ->withInput()
                    ->with('error', 'Ada produk yang sudah tidak tersedia. Silakan cek ulang keranjang.');
            }

            $price = $ci->price ?? $product->price ?? 0;

            if ($ci->qty > $product->stock) {
                return redirect()
                    ->route('checkout.create')
                    ->withInput()
                    ->with('error', 'Stok produk "' . $product->name . '" tidak mencukupi.');
            }

            $subtotal += $price * $ci->qty;
        }

        $shipping   = 0; // bisa lu isi logic ongkir nanti
        $grandTotal = $subtotal + $shipping;

        // 3.5) Generate kode pesanan (wajib karena kolom 'code' NOT NULL)
        // Pastikan panjangnya muat di kolom 'code' (biasanya varchar 50 ke atas aman)
        $orderCode = 'CMP-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));

        DB::beginTransaction();

        try {
            // 4) Buat order
            /** @var \App\Models\Order $order */
            $order = Order::create([
    'user_id'          => $user->id,
    'store_id'         => $storeId,

    'code'             => $orderCode,

    // data pemesan
    'customer_name'    => $data['customer_name'],
    'customer_phone'   => $data['customer_phone'],
    'customer_email'   => $data['customer_email'] ?? null,

    // kolom legacy: wajib di DB, jadi kita isi sama dengan customer_phone
    'phone'            => $data['customer_phone'],

                // pengantaran / titik temu di kampus
                'shipping_address' => $data['shipping_address'],
                'shipping_note'    => $data['shipping_note'] ?? null,

                // pembayaran
                'payment_method'   => $data['payment_method'], // qris / cod
                'payment_status'   => $data['payment_method'] === 'qris' ? 'pending' : 'unpaid',

                // angka
                'subtotal'         => $subtotal,
                'shipping_cost'    => $shipping,
                'total_price'      => $grandTotal,

                // status order
                'status'           => 'pending',
            ]);

            // 5) Order items + kurangi stok
foreach ($cartItems as $ci) {
    $product = $ci->product;
    $price   = $ci->price ?? $product->price ?? 0;
    $line    = $price * $ci->qty;

    OrderItem::create([
        'order_id'   => $order->id,
        'product_id' => $product->id,
        'qty'        => $ci->qty,
        'price'      => $price,
        'subtotal'   => $line,   // <--- ISI FIELD 'subtotal'
    ]);

    $product->decrement('stock', $ci->qty);
}


            // 6) Bersihkan item dari keranjang
            CartItem::whereIn('id', $cartItems->pluck('id'))->delete();

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Checkout gagal membuat pesanan', [
                'user_id'   => $user->id,
                'message'   => $e->getMessage(),
                'exception' => $e,
            ]);

            if (config('app.debug')) {
                throw $e;
            }

            return redirect()
                ->route('checkout.create')
                ->withInput()
                ->with('error', 'Gagal membuat pesanan. Coba lagi beberapa saat.');
        }

        // 7) Redirect setelah pesanan berhasil dibuat
        if ($data['payment_method'] === 'qris') {
            // QRIS -> langsung ke halaman pembayaran (payment.blade.php)
            return redirect()
                ->route('checkout.payment', $order)
                ->with(
                    'success',
                    'Pesanan berhasil dibuat. Silakan selesaikan pembayaran dengan scan QR.'
                );
        }

        // COD -> ke detail pesanan (Pesanan Saya)
        return redirect()
            ->route('orders.show.buyer', $order)
            ->with(
                'success',
                'Pesanan COD berhasil dibuat. Silakan tunggu konfirmasi dan instruksi dari penjual.'
            );
    }

    /**
     * Halaman pembayaran (step 3) - QRIS / COD.
     */
    public function payment(Request $request, Order $order)
    {
        $user = $request->user();

        // Hindari user lain buka pembayaran pesanan orang
        if ($order->user_id !== $user->id) {
            abort(403);
        }

        // Kode pesanan (kalau tidak ada field code, pakai fallback)
        $orderCode = $order->code ?? 'CMP-' . str_pad($order->id, 6, '0', STR_PAD_LEFT);

        $amount        = $order->total_price ?? 0;
        $paymentMethod = $order->payment_method;

        // Dummy data dulu sampai integrasi gateway beneran
        $paymentCode  = $order->payment_code  ?? ('PAY-' . str_pad($order->id, 8, '0', STR_PAD_LEFT));
        $paymentQrUrl = $order->payment_qr_url ?? null;

        $expiredAt = $order->payment_expired_at
            ? $order->payment_expired_at->format('Y-m-d H:i:s')
            : now()->addMinutes(15)->format('Y-m-d H:i:s');

        return view('checkout.payment', [
            'order'         => $order,
            'orderCode'     => $orderCode,
            'amount'        => $amount,
            'paymentMethod' => $paymentMethod,
            'paymentCode'   => $paymentCode,
            'paymentQrUrl'  => $paymentQrUrl,
            'expiredAt'     => $expiredAt,
        ]);
    }
}

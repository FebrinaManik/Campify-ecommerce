<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct()
    {
        // Double safety, di route sudah pakai middleware('auth') juga
        $this->middleware('auth');
    }

    /**
     * Halaman keranjang.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $items = CartItem::with('product.store')
            ->where('user_id', $user->id)
            ->get()
            // buang item yang product-nya sudah kehapus
            ->filter(fn (CartItem $item) => $item->product !== null);

        // Total pakai harga di cart kalau ada (freeze), fallback ke harga produk
        $total = $items->sum(function (CartItem $item) {
            $price = $item->price ?? $item->product->price ?? 0;
            return $item->qty * $price;
        });

        return view('cart.index', compact('items', 'total'));
    }

    /**
     * Tambah produk ke keranjang.
     */
    public function add(Request $request, Product $product)
    {
        $user = $request->user();

        // Produk tidak aktif / stok 0 → stop
        if (! $product->isAvailable()) {
            return back()->with('error', 'Produk sedang tidak tersedia atau stok habis.');
        }

        // Validasi qty
        $data = $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $qty = (int) $data['qty'];

        // Cari item existing di keranjang
        $item = CartItem::firstOrNew([
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);

        $newQty = $item->exists ? $item->qty + $qty : $qty;

        // Jangan lewat stok
        if ($newQty > $product->stock) {
            return back()
                ->withInput()
                ->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock);
        }

        $item->qty   = $newQty;
        // freeze price saat ditambahkan (pastikan kolom `price` ada di cart_items)
        $item->price = $product->price;
        $item->save();

        // Kalau user klik "Beli Sekarang", langsung lempar ke checkout
        // dan kirim hanya 1 item ini lewat query items[]
        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.create', [
                'items' => [$item->id],
            ])->with('success', 'Produk ditambahkan ke keranjang. Silakan lanjut checkout.');
        }

        // Default: hanya tambah ke keranjang
        return back()->with('success', 'Produk masuk ke keranjang.');
    }

    /**
     * Update jumlah item di keranjang.
     */
    public function update(Request $request, CartItem $item)
    {
        $user = $request->user();
        abort_unless($item->user_id === $user->id, 403);

        $data = $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        // Kalau produk sudah nggak ada / nggak available, hapus item
        if (! $item->product || ! $item->product->isAvailable()) {
            $item->delete();

            return back()->with('error', 'Produk sudah tidak tersedia. Item dihapus dari keranjang.');
        }

        $qty = (int) $data['qty'];

        if ($qty > $item->product->stock) {
            return back()
                ->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $item->product->stock);
        }

        $item->update(['qty' => $qty]);

        return back()->with('success', 'Jumlah diperbarui.');
    }

    /**
     * Hapus item dari keranjang.
     */
    public function destroy(Request $request, CartItem $item)
    {
        $user = $request->user();
        abort_unless($item->user_id === $user->id, 403);

        $item->delete();

        return back()->with('success', 'Item dihapus.');
    }
}

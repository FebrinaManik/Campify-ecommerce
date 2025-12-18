<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Tampilkan daftar produk milik toko seller.
     */
    public function index(Request $request)
    {
        $user  = $request->user();
        $store = $user->store;

        abort_if(! $store, 403);

        $search = trim((string) $request->input('q'));

        $productsQuery = Product::with('category')
            ->where('store_id', $store->id);

        if ($search !== '') {
            $productsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                  ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        $products = $productsQuery
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('seller.products.index', [
            'store'    => $store,
            'products' => $products,
            'search'   => $search,
        ]);
    }

    /**
     * Form tambah produk baru.
     */
    public function create(Request $request)
    {
        $user  = $request->user();
        $store = $user->store;

        abort_if(! $store, 403);

        // batasi ke 5 kategori utama
        $categories = Category::orderBy('id')
            ->take(5)
            ->get();

        // pakai view yang sama untuk create & edit
        return view('seller.products.create', [
            'mode'       => 'create',
            'store'      => $store,
            'categories' => $categories,
            'product'    => null,
        ]);
    }

    /**
     * Simpan produk baru.
     */
    public function store(Request $request)
    {
        $user  = $request->user();
        $store = $user->store;
        abort_if(! $store, 403);

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|in:0,1',
        ]);

        // upload file ke storage/app/public/products
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            // simpan path relatif ke kolom "image" (contoh: "products/abc.jpg")
            $data['image'] = $path;
        }

        $data['store_id']  = $store->id;
        $data['slug']      = Str::slug($data['name'].'-'.Str::random(5));
        $data['is_active'] = array_key_exists('is_active', $data)
            ? (bool) $data['is_active']
            : true;

        Product::create($data);

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk dibuat.');
    }

    /**
     * Form edit produk (pakai layout yang sama seperti create).
     */
    public function edit(Request $request, Product $product)
    {
        $user = $request->user();

        // pastikan produk milik toko user
        abort_unless($product->store?->user_id === $user->id, 403);

        $store = $product->store;

        $categories = Category::orderBy('id')
            ->take(5)
            ->get();

        // tetap pakai view 'seller.products.create' tapi dengan mode edit
        return view('seller.products.create', [
            'mode'       => 'edit',
            'store'      => $store,
            'categories' => $categories,
            'product'    => $product,
        ]);
    }

    /**
     * Update produk.
     */
    public function update(Request $request, Product $product)
    {
        $user = $request->user();
        abort_unless($product->store?->user_id === $user->id, 403);

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            // DI SINI: samakan dengan form edit yang pakai name="thumbnail"
            'thumbnail'   => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|in:0,1',
        ]);

        // ganti file jika ada upload baru
        if ($request->hasFile('thumbnail')) {
            // hapus file lama kalau ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // simpan file baru ke storage/app/public/products
            $newPath = $request->file('thumbnail')->store('products', 'public');
            // update kolom "image" dengan path relatif baru
            $product->image = $newPath;
        }

        $product->fill([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'price'       => $data['price'],
            'stock'       => $data['stock'],
            'category_id' => $data['category_id'],
        ]);

        if (array_key_exists('is_active', $data)) {
            $product->is_active = (bool) $data['is_active'];
        }

        // kalau nama berubah, regenerate slug
        if ($product->isDirty('name')) {
            $product->slug = Str::slug($data['name'].'-'.Str::random(5));
        }

        $product->save();

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk diperbarui.');
    }

    /**
     * Hapus produk.
     */
    public function destroy(Request $request, Product $product)
    {
        $user = $request->user();
        abort_unless($product->store?->user_id === $user->id, 403);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk dihapus.');
    }
}

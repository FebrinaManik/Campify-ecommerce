<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Katalog untuk user (Jelajahi Campify)
     */
    public function userCatalog(Request $request)
    {
        $q             = trim((string) $request->input('q', ''));
        $categoryParam = $request->input('category') ?? $request->input('kategori');

        // Base query: hanya produk aktif & ada stok
        $productsQuery = Product::available()
            ->with(['store', 'category']);

        // Pencarian
        if ($q !== '') {
            $productsQuery->search($q);
        }

        // Filter kategori (support ?category= dan ?kategori= biar aman)
        if ($categoryParam) {
            $productsQuery->whereHas('category', function ($c) use ($categoryParam) {
                $c->where('slug', $categoryParam)
                  ->orWhere('name', 'like', "%{$categoryParam}%");
            });
        }

        // Kalau nanti kamu butuh grid produk umum di katalog, ini sudah siap
        $products = $productsQuery
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        // Produk unggulan (section "Produk Unggulan Kami")
        // – tetap hanya produk aktif & ada stok
        // – utamakan yang punya gambar (kolom image baru)
        $featuredProducts = Product::available()
            ->whereNotNull('image')              // gambar file di storage/app/public
            ->with(['store', 'category'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('catalog.user', [
            'products'         => $products,        // meskipun belum dipakai di Blade, boleh tetap dikirim
            'featuredProducts' => $featuredProducts,
            'q'                => $q,
            'selectedCategory' => $categoryParam,
        ]);
    }

    /**
     * Public shop index (list biasa + filter harga, kategori, tag)
     */
    public function index(Request $request)
    {
        // Ambil parameter dari query string
        $q        = trim((string) $request->input('q', ''));    // keyword (search & tag)
        $category = $request->input('category');                // fashion | food | service (atau slug kategori)
        $sort     = $request->input('sort', 'latest');          // latest | price_asc | price_desc | popular

        // Base query: hanya produk aktif & ada stok
        $query = Product::available()
            ->with(['store', 'category']);

        // ====== FILTER KEYWORD ======
        if ($q !== '') {
            $query->search($q);
        }

        // ====== FILTER KATEGORI (3 kategori utama / slug kategori) ======
        if ($category) {
            $query->whereHas('category', function ($c) use ($category) {
                $c->where('slug', $category)
                  ->orWhere('name', 'like', "%{$category}%");
            });
        }

        // ====== SORTING ======
        switch ($sort) {
            case 'price_asc':        // Termurah dulu
                $query->orderBy('price', 'asc');
                break;

            case 'price_desc':       // Termahal dulu
                $query->orderBy('price', 'desc');
                break;

            case 'popular':
                // TODO: ganti ke metrik populer (misal jumlah terjual) kalau sudah siap
                $query->orderByDesc('created_at');
                break;

            case 'latest':
            default:                 // Produk terbaru
                $query->orderByDesc('created_at');
                break;
        }

        $products = $query
            ->paginate(12)
            ->withQueryString(); // bawa q/category/sort ke pagination

        return view('shop.index', [
            'products'         => $products,
            'q'                => $q,
            'sort'             => $sort,
            'selectedCategory' => $category,
        ]);
    }

    /**
     * Detail produk
     */
    public function show($product)
    {
        $product = Product::with(['store', 'category'])
            ->where(function ($q) use ($product) {
                $q->where('id', $product)
                  ->orWhere('slug', $product);
            })
            ->firstOrFail();

        $related = Product::available()
            ->where('store_id', $product->store_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(8)
            ->get();

        return view('shop.show', compact('product', 'related'));
    }
}

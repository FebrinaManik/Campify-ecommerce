<?php 

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Listing produk (katalog sederhana).
     */
    public function index(Request $request)
    {
        $search = $request->input('s') ?? $request->input('q');

        $query = Product::with(['store', 'category'])
            ->where('is_active', true)
            ->select('*'); // tambah ini biar accessor jalan aman

        if (!empty($search)) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($request->filled('sort')) {
            switch ($request->input('sort')) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        return view('products.index', [
            'products' => $products,
            'search'   => $search,
        ]);
    }

    /**
     * Detail produk.
     */
    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }

        $product->loadMissing(['store', 'category']);

        return view('products.show', compact('product'));
    }
}

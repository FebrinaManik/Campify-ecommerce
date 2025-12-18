<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function store(Request $request, Product $product)
    {
        $user = $request->user();

        $data = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        // Hanya boleh review kalau pernah beli (paid/completed)
        $hasOrder = OrderItem::where('product_id', $product->id)
            ->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->whereIn('status', ['paid', 'completed']);
            })
            ->exists();

        if (! $hasOrder) {
            return back()
                ->with('error', 'Kamu hanya bisa memberi ulasan kalau sudah pernah membeli produk ini.')
                ->withInput();
        }

        // 1 user 1 ulasan per produk – kalau sudah ada, update
        ProductReview::updateOrCreate(
            [
                'product_id' => $product->id,
                'user_id'    => $user->id,
            ],
            [
                'rating'  => $data['rating'],
                'comment' => $data['comment'] ?? null,
            ]
        );

        return back()->with('success', 'Terima kasih, ulasanmu sudah tersimpan.');
    }
}

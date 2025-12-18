<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with('store')->where('is_active',true)->latest()->paginate(12);
        $categories = Category::orderBy('name')->get();
        return view('home', compact('products','categories'));
    }
}

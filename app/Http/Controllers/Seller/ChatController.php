<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user  = $request->user();
        $store = $user->store;

        abort_if(!$store, 403, 'Kamu belum punya toko.');

        // Belum ada tabel chat → sementara statistik 0 dulu
        $stats = [
            'total'  => 0,
            'unread' => 0,
            'today'  => 0,
        ];

        // Nanti bisa diganti dengan daftar percakapan dari DB
        $conversations = collect(); // kosong dulu

        return view('seller.chat.index', [
            'store'         => $store,
            'stats'         => $stats,
            'conversations' => $conversations,
        ]);
    }
}

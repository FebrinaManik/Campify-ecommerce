<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function create(Request $request)
    {
        $user = $request->user();

        // Kalau SUDAH punya toko, langsung ke dashboard seller
        if ($user->store) {
            return redirect()->route('seller.dashboard');
        }

        // Kalau BELUM punya toko -> tampilkan form buka toko
        return view('seller.store.create', [
            'user' => $user,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        // Safety tambahan: kalau user sudah punya toko, jangan izinkan POST kedua
        if ($user->store) {
            return redirect()->route('seller.dashboard');
        }

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'address'     => 'required|string',
            'phone'       => 'nullable|string|max:30',
            'logo'        => 'nullable|image|max:2048',
        ]);

        // Upload logo kalau ada
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('stores', 'public');
        }

        // Tambah kolom yang wajib di DB
        $data['slug']   = Str::slug($data['name'].'-'.Str::random(5));
        // user_id diisi otomatis lewat relasi $user->store()

        // Bikin store baru lewat relasi user
        $store = $user->store()->create($data);

        return redirect()
            ->route('seller.dashboard')
            ->with('success', 'Toko berhasil dibuat.');
    }
}

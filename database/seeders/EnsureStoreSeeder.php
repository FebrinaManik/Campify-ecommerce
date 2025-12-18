<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Store;

class EnsureStoreSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'seller@campify.test'; // ganti kalau pakai email lain
        $seller = User::where('email', $email)->first();

        if (!$seller) {
            $seller = User::create([
                'name' => 'Seller Pradita',
                'email' => $email,
                'role' => 'seller',
                'password' => 'password', // di-hash otomatis kalau casts password=>hashed
            ]);
        }

        Store::firstOrCreate(
            ['user_id' => $seller->id],
            [
                'name' => 'Toko Seller Pradita',
                'slug' => 'toko-seller-pradita',
                'description' => 'Merch & kebutuhan mahasiswa',
                'is_active' => true,
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Store;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 👤 User default
        $user = User::firstOrCreate(
            ['email' => 'admin@campify.test'],
            [
                'name'     => 'Admin Campify',
                'password' => Hash::make('password'), // password: "password"
            ]
        );

        // 🏷️ Kategori default: F&B, Barang, Jasa
       $categoriesData = [
    ['name' => 'F&B',   'slug' => 'fnb'],
    ['name' => 'Barang','slug' => 'barang'],
    ['name' => 'Jasa',  'slug' => 'jasa'],
];

foreach ($categoriesData as $cat) {
    Category::firstOrCreate(
        ['slug' => $cat['slug']],
        ['name' => $cat['name']]
    );
}


        $barangCategory = Category::where('slug', 'barang')->first();

        // 🏪 Toko default
        $store = Store::firstOrCreate(
            ['slug' => 'toko-default'],
            [
                'user_id'     => $user->id,
                'name'        => 'Toko Default',
                'description' => 'Toko bawaan sistem.',
                'is_active'   => 1,
            ]
        );

        // 🛍️ Produk contoh
        Product::firstOrCreate(
            ['slug' => 'kaos-campify'],
            [
                'name'        => 'Kaos Campify',
                'price'       => 99000,
                'description' => 'Kaos original Campify!',
                'stock'       => 25,
                'category_id' => $barangCategory?->id,
                'store_id'    => $store->id,
                'is_active'   => true,
            ]
        );
    }
}

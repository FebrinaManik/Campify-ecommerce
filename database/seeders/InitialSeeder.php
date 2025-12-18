<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Store;
use App\Models\Category;
use App\Models\Product;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        $admin = \App\Models\User::factory()->create([
            'name'=>'Admin Campify','email'=>'admin@campify.test',
            'role'=>'admin','password'=>'password'
        ]);

        $seller = \App\Models\User::factory()->create([
            'name'=>'Seller Pradita','email'=>'seller@campify.test',
            'role'=>'seller','password'=>'password'
        ]);

        $buyer = \App\Models\User::factory()->create([
            'name'=>'Mahasiswa Pradita','email'=>'buyer@campify.test',
            'role'=>'buyer','password'=>'password'
        ]);

        $store = \App\Models\Store::create([
            'user_id'=>$seller->id,'name'=>'Toko Seller Pradita',
            'slug'=>'toko-seller-pradita','description'=>'Merch & kebutuhan mahasiswa'
        ]);

        $cat = \App\Models\Category::create(['name'=>'Merch', 'slug'=>'merch']);

        \App\Models\Product::factory()->count(8)->create([
            'store_id'=>$store->id,'category_id'=>$cat->id
        ]);
    }
}


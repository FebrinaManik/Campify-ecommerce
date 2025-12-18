<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\{User,Store,Category,Product};

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::whereEmail('seller@campify.test')->first();
        $store = $seller?->store;
        if (!$store) return;

        $cat = Category::firstOrCreate(['slug'=>'merch'], ['name'=>'Merch']);
        for ($i=1; $i<=6; $i++) {
            $name = "Produk Kampus $i";
            Product::firstOrCreate(
                ['slug'=>Str::slug($name.'-'.Str::random(4))],
                [
                  'store_id'=>$store->id,'category_id'=>$cat->id,'name'=>$name,
                  'description'=>'Produk contoh Campify','stock'=>rand(5,20),
                  'price'=>rand(15000,120000),'is_active'=>true
                ]
            );
        }
    }
}

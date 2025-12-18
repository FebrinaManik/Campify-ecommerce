<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // BERSIHKAN tabel categories dulu
        Schema::disableForeignKeyConstraints();
        Category::truncate();
        Schema::enableForeignKeyConstraints();

        // 3 kategori utama, nama persis seperti yang lu mau
        $categories = [
            [
                'name'        => 'Fashion & Stuff',
                'description' => 'Merch, apparel, aksesoris',
            ],
            [
                'name'        => 'Food & Drinks',
                'description' => 'Snack, minuman, kopi',
            ],
            [
                'name'        => 'Service & Others',
                'description' => 'Jasa desain, event, dll.',
            ],
        ];

        foreach ($categories as $data) {
            // Model Category lu sudah $fillable: name, slug, description
            // slug bakal otomatis diisi di boot() kalau lu pakai kode sebelumnya
            Category::create($data);
        }

        if ($this->command) {
            $this->command->info('Categories seeded: '.Category::count());
        }
    }
}

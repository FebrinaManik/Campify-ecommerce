<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class FixUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'seller@campify.test'],
            ['name' => 'Seller Pradita', 'role' => 'seller', 'password' => 'password']
        );
    }
}

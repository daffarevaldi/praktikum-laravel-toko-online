<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 1 admin user
        $this->call(AdminUserSeeder::class);

        // 2. Buat 4 kategori
        foreach (['Elektronik', 'Pakaian', 'Makanan', 'Buku'] as $nama) {
            \App\Models\Category::create([
                'name' => $nama,
                'slug' => \Illuminate\Support\Str::slug($nama),
            ]);
        }

        // 3. Buat 20 produk dummy
        \App\Models\Product::factory(20)->create();
    }
}
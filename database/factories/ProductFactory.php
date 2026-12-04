<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    
    public function definition(): array
    {
        return [

            'name' => fake()->randomElement(['Kemeja Polos', 'Laptop Kerja', 'Kopi Arabika', 'Novel Fiksi', 'Mouse Wireless', 'Jaket Hoodie', 'Keripik Pedas', 'Buku Pemrograman']) . ' ' . fake()->numerify('Seri-##'),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(10000, 500000),
            'stock' => fake()->numberBetween(0, 100),
            'category_id'=>\App\Models\Category::inRandomOrder()->value('id'),
        ];
    }
}

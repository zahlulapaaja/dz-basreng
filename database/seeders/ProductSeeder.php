<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create(['name' => 'Basreng Original', 'price' => 25000]);
        Product::create(['name' => 'Basreng Pedas Daun Jeruk', 'price' => 27000]);
    }
}

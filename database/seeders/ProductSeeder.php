<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Kopi Hitam Balaweling',
            'sku' => 'KOP-001',
            'price' => 15000,
            'stock' => 50
        ]);

        Product::create([
            'name' => 'Nasi Goreng Spesial',
            'sku' => 'NAS-002',
            'price' => 25000,
            'stock' => 30
        ]);
    }
}

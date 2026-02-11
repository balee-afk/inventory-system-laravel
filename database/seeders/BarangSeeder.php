<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Barang::create([
            'name' => 'Laptop ASUS ROG',
            'category' => 'Electronics',
            'supplier_id' => 1,
            'unit_of_measure' => 'Unit',
            'price_per_unit' => 15000000,
            'min_stock' => 5,
        ]);

        \App\Models\Barang::create([
            'name' => 'Mouse Logitech',
            'category' => 'Accessories',
            'supplier_id' => 2,
            'unit_of_measure' => 'Unit',
            'price_per_unit' => 150000,
            'min_stock' => 10,
        ]);

        \App\Models\Barang::create([
            'name' => 'Keyboard Mechanical',
            'category' => 'Accessories',
            'supplier_id' => 1,
            'unit_of_measure' => 'Unit',
            'price_per_unit' => 500000,
            'min_stock' => 8,
        ]);

        \App\Models\Barang::create([
            'name' => 'Monitor Dell 24"',
            'category' => 'Electronics',
            'supplier_id' => 1,
            'unit_of_measure' => 'Unit',
            'price_per_unit' => 2500000,
            'min_stock' => 3,
        ]);

        \App\Models\Barang::create([
            'name' => 'Printer Epson',
            'category' => 'Electronics',
            'unit_of_measure' => 'Unit',
            'price_per_unit' => 3000000,
            'min_stock' => 2,
        ]);
    }
}

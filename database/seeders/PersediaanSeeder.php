<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PersediaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Persediaan::create([
            'product_id' => 1, // Laptop
            'quantity' => 8, // 10 IN - 2 OUT
            'warehouse_location' => 'Gudang A - Rak 1',
            'entry_date' => now()->subDays(10),
            'expiration_date' => null,
        ]);

        \App\Models\Persediaan::create([
            'product_id' => 2, // Mouse
            'quantity' => 45, // 50 IN - 5 OUT
            'warehouse_location' => 'Gudang B - Rak 2',
            'entry_date' => now()->subDays(5),
            'expiration_date' => null,
        ]);

        \App\Models\Persediaan::create([
            'product_id' => 3, // Keyboard
            'quantity' => 20,
            'warehouse_location' => 'Gudang B - Rak 3',
            'entry_date' => now()->subDays(3),
            'expiration_date' => null,
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // IN Transactions (Purchases)
        $t1 = \App\Models\Transaksi::create([
            'transaction_date' => now()->subDays(10),
            'transaction_type' => 'IN',
            'product_id' => 1, // Laptop
            'supplier_id' => 1, // PT. Teknologi Maju
            'quantity' => 10,
            'total_price' => 150000000,
        ]);
        \App\Models\Barang::find(1)->increment('total_stock', 10);

        $t2 = \App\Models\Transaksi::create([
            'transaction_date' => now()->subDays(5),
            'transaction_type' => 'IN',
            'product_id' => 2, // Mouse
            'supplier_id' => 2, // CV. Alat Tulis Murah
            'quantity' => 50,
            'total_price' => 7500000,
        ]);
        \App\Models\Barang::find(2)->increment('total_stock', 50);

        // OUT Transactions (Sales)
        $t3 = \App\Models\Transaksi::create([
            'transaction_date' => now()->subDays(2),
            'transaction_type' => 'OUT',
            'product_id' => 1, // Laptop
            'quantity' => 2,
            'total_price' => 35000000, 
        ]);
        \App\Models\Barang::find(1)->decrement('total_stock', 2);

        $t4 = \App\Models\Transaksi::create([
            'transaction_date' => now()->subDays(1),
            'transaction_type' => 'OUT',
            'product_id' => 2, // Mouse
            'quantity' => 5,
            'total_price' => 1000000, 
        ]);
        \App\Models\Barang::find(2)->decrement('total_stock', 5);
    }
}

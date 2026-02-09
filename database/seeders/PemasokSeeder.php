<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PemasokSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Pemasok::create([
            'name' => 'PT. Teknologi Maju',
            'contact_person' => 'Budi Santoso',
            'phone' => '021-12345678',
            'email' => 'tech@maju.com',
            'address' => 'Jakarta System',
        ]);

        \App\Models\Pemasok::create([
            'name' => 'CV. Komputer Jaya',
            'contact_person' => 'Siti Aminah',
            'phone' => '021-87654321',
            'email' => 'sales@komputerjaya.com',
            'address' => 'Bandung IT Center',
        ]);

        \App\Models\Pemasok::create([
            'name' => 'Toko Elektronik Murah',
            'contact_person' => 'Agus Setiawan',
            'phone' => '08123456789',
            'email' => 'info@tem.com',
            'address' => 'Surabaya Electronic Mall',
        ]);
    }
}

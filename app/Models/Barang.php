<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'name',
        'category',
        'supplier_id',
        'unit_of_measure',
        'price_per_unit',
        'min_stock',
        'total_stock',
    ];

    public function supplier()
    {
        return $this->belongsTo(Pemasok::class, 'supplier_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaksi::class, 'product_id');
    }

    public function inventories()
    {
        return $this->hasMany(Persediaan::class, 'product_id');
    }
}

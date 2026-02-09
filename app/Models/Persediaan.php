<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persediaan extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
        'warehouse_location',
        'entry_date',
        'expiration_date',
    ];

    public function product()
    {
        return $this->belongsTo(Barang::class, 'product_id');
    }
}

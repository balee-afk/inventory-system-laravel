<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'transaction_date',
        'transaction_type',
        'product_id',
        'quantity',
        'total_price',
        'supplier_id',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Barang::class, 'product_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Pemasok::class, 'supplier_id');
    }
    //
}

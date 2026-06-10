<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailOrder extends Model
{
    protected $table    = 'detail_orders';
    protected $fillable = [
        'order_id', 'jenis_bunga_id', 'jumlah',
        'harga_satuan', 'total_belanja', 'total_bayar'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function jenisBunga()
    {
        return $this->belongsTo(JenisBunga::class, 'jenis_bunga_id');
    }
}
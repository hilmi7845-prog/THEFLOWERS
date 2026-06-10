<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'kode_order',
        'alamat_pengiriman',
        'status',
        'metode_pembayaran',
        'status_pembayaran',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailOrders()
    {
        return $this->hasMany(DetailOrder::class, 'order_id');
    }

    public function getTotalBayarAttribute()
    {
        return $this->detailOrders->sum('total_bayar');
    }

    public static function generateKodeOrder(): string
    {
        $prefix = 'ORD';
        $date   = now()->format('Ymd');
        $last   = self::whereDate('created_at', today())->count() + 1;
        return $prefix . $date . str_pad($last, 4, '0', STR_PAD_LEFT);
    }
}
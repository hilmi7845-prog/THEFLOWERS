<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisBunga extends Model
{
    protected $table    = 'jenis_bunga';
    protected $fillable = ['categori_id', 'nama_bunga', 'deskripsi', 'harga', 'stok', 'gambar'];

    public function kategori()
    {
        return $this->belongsTo(CategoriBunga::class, 'categori_id');
    }

    public function detailOrders()
    {
        return $this->hasMany(DetailOrder::class);
    }
}
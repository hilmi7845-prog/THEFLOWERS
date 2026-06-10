<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriBunga extends Model
{
    protected $table    = 'categori_bunga';
    protected $fillable = ['nama_kategori', 'deskripsi'];

    public function jenisBunga()
    {
        return $this->hasMany(JenisBunga::class, 'categori_id');
    }
}
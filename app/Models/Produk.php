<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
protected $fillable = ['kategori_id', 'nama', 'harga', 'stok', 'deskripsi'];
public function kategori() { return $this->belongsTo(Kategori::class); }
public function pesanans() {
return $this->belongsToMany(Pesanan::class, 'pesanan_produk')
                ->withPivot('jumlah', 'harga_satuan')->withTimestamps();
}
}

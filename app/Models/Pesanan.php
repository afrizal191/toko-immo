<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
protected $fillable = ['pelanggan_id', 'user_id', 'tanggal', 'status', 'total'];
protected $casts = ['tanggal' => 'date'];
public function pelanggan() { return $this->belongsTo(Pelanggan::class); }
public function user() { return $this->belongsTo(User::class); }
public function produks() {
    return $this->belongsToMany(Produk::class, 'pesanan_produk')
                ->withPivot('jumlah', 'harga_satuan')->withTimestamps();
}
}
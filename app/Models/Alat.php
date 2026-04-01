<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';

    protected $fillable = [
        'nama_barang',
        'id_kategori',
        'stok',
        'status'
    ];

    public function peminjaman()
{
    return $this->hasMany(Peminjaman::class);
}

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }
}

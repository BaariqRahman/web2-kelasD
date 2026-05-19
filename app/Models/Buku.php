<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    // inialisasi primary key
    protected $primaryKey = 'id';
    // kolom yang bisa diisi
    protected $fillable = [
        'kode_buku',
        'judul',
        'penulis',
        'harga',
        'stok',
        'tahun_terbit',
        'kategori_id'
    ];

    // kolom yang tidak bisa diisi
    // protected $guarded = ['id'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
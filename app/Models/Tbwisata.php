<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tbwisata extends Model
{
    protected $table = 'tbwisata';

    protected $primaryKey = 'id_wisata';

    public $timestamps = false;

    protected $fillable = [
        'nama_wisata',
        'lokasi',
        'id_kategori',
        'gambar',
    ];

    protected $casts = [
        'id_kategori' => 'integer',
    ];

    // Kategori induk wisata ini, contoh: Gunung, Pantai, Danau.
    public function kategoriWisata()
    {
        return $this->belongsTo(TbKategoriWisata::class, 'id_kategori', 'id_kategori');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbKategoriWisata extends Model
{
    protected $table = 'tbkategori_wisata';

    protected $primaryKey = 'id_kategori';

    public $timestamps = false;

    protected $fillable = ['kategori'];

    public function wisatas()
    {
        return $this->hasMany(Tbwisata::class, 'id_kategori', 'id_kategori');
    }
}

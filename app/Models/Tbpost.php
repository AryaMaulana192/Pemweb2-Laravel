<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tbpost extends Model
{
    protected $table = 'tbpost';

    // Primary key tabel tbpost adalah id_post, bukan id.
    protected $primaryKey = 'id_post';

    // Tabel tbpost tidak mempunyai kolom created_at dan updated_at.
    public $timestamps = false;

    protected $fillable = [
        'judul_post',
        'isi_post',
        'tgl_post',
        'id_kategori',
        'status',
        'gambar',
    ];

    protected $casts = [
        'tgl_post' => 'date',
        'id_kategori' => 'integer',
        'status' => 'integer',
    ];
}

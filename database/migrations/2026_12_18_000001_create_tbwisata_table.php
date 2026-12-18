<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel kategori wisata, berperan sebagai induk seperti tbbidang
        // pada Menu Subbidang sebelumnya.
        if (! Schema::hasTable('tbkategori_wisata')) {
            Schema::create('tbkategori_wisata', function (Blueprint $table) {
                $table->id('id_kategori');
                $table->string('kategori');
            });
        }

        // Tabel destinasi wisata, berperan seperti tbsubbidang sebelumnya:
        // setiap wisata mempunyai satu kategori induk.
        if (! Schema::hasTable('tbwisata')) {
            Schema::create('tbwisata', function (Blueprint $table) {
                $table->id('id_wisata');
                $table->string('nama_wisata');
                $table->string('lokasi');
                $table->unsignedBigInteger('id_kategori');
                $table->string('gambar')->nullable();
                $table->foreign('id_kategori')
                    ->references('id_kategori')
                    ->on('tbkategori_wisata');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbwisata');
        Schema::dropIfExists('tbkategori_wisata');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel tbpost adalah tabel praktikum yang mungkin sudah ada di
        // database lokal, jadi migration ini tidak menimpanya. Migration
        // hanya membuat tabel bila belum ada, atau menambahkan kolom
        // gambar bila tabel lama belum mempunyai kolom tersebut.
        if (! Schema::hasTable('tbpost')) {
            Schema::create('tbpost', function (Blueprint $table) {
                $table->id('id_post');
                $table->string('judul_post');
                $table->text('isi_post')->nullable();
                $table->date('tgl_post')->nullable();
                $table->integer('id_kategori')->default(0);
                $table->tinyInteger('status')->default(1);
                $table->string('gambar')->nullable();
            });

            return;
        }

        if (! Schema::hasColumn('tbpost', 'gambar')) {
            Schema::table('tbpost', function (Blueprint $table) {
                $table->string('gambar')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Sengaja tidak menghapus tabel tbpost saat rollback, karena tabel
        // ini dapat berisi data praktikum yang sudah ada sebelumnya.
    }
};

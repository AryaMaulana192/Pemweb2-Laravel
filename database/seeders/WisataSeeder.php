<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WisataSeeder extends Seeder
{
    /**
     * Isi kategori dan contoh destinasi wisata Indonesia.
     *
     * Jalankan dengan:
     * php artisan db:seed --class=WisataSeeder
     */
    public function run(): void
    {
        $kategori = ['Gunung', 'Pantai', 'Danau', 'Budaya', 'Air Terjun'];
        $idKategori = [];

        foreach ($kategori as $nama) {
            $idKategori[$nama] = DB::table('tbkategori_wisata')
                ->where('kategori', $nama)
                ->value('id_kategori')
                ?? DB::table('tbkategori_wisata')->insertGetId(['kategori' => $nama]);
        }

        // nama wisata, lokasi, kategori, file gambar
        $wisata = [
            ['Gunung Bromo', 'Jawa Timur', 'Gunung', 'images/post/wisata-1.jpg'],
            ['Candi Borobudur', 'Jawa Tengah', 'Budaya', 'images/post/wisata-2.jpg'],
            ['Raja Ampat', 'Papua Barat Daya', 'Pantai', 'images/post/wisata-3.jpg'],
            ['Danau Toba', 'Sumatera Utara', 'Danau', 'images/post/wisata-4.jpg'],
            ['Pantai Kuta', 'Bali', 'Pantai', 'images/post/wisata-5.jpg'],
            ['Kawah Ijen', 'Jawa Timur', 'Gunung', 'images/post/wisata-6.jpg'],
            ['Air Terjun Tumpak Sewu', 'Jawa Timur', 'Air Terjun', 'images/post/wisata-7.jpg'],
            ['Gunung Rinjani', 'Nusa Tenggara Barat', 'Gunung', 'images/post/wisata-8.jpg'],
            ['Pulau Komodo', 'Nusa Tenggara Timur', 'Pantai', 'images/post/wisata-9.jpg'],
            ['Danau Kelimutu', 'Nusa Tenggara Timur', 'Danau', 'images/post/wisata-10.jpg'],
        ];

        foreach ($wisata as [$nama, $lokasi, $namaKategori, $gambar]) {
            DB::table('tbwisata')->updateOrInsert(
                ['nama_wisata' => $nama],
                [
                    'lokasi' => $lokasi,
                    'id_kategori' => $idKategori[$namaKategori],
                    'gambar' => $gambar,
                ]
            );
        }

        $total = DB::table('tbwisata')->count();
        $this->command?->info("Data wisata terisi {$total} destinasi pada tabel tbwisata.");
    }
}

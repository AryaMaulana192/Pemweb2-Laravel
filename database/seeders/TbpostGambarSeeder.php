<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TbpostGambarSeeder extends Seeder
{
    /**
     * Lengkapi kolom gambar pada tabel tbpost dengan gambar pemandangan
     * wisata alam Indonesia yang berbeda-beda untuk setiap baris.
     *
     * Jalankan dengan:
     * php artisan db:seed --class=TbpostGambarSeeder
     */
    public function run(): void
    {
        // 22 file gambar wisata tersedia di folder public/images/post.
        $daftarGambar = [];
        for ($i = 1; $i <= 22; $i++) {
            $daftarGambar[] = "images/post/wisata-{$i}.jpg";
        }

        // Bila tabel masih kosong, buat data post contoh bertema wisata
        // Indonesia yang gambarnya langsung terisi berbeda-beda.
        if (DB::table('tbpost')->count() === 0) {
            $judulPost = [
                'Gunung Bromo, Jawa Timur',
                'Candi Borobudur, Jawa Tengah',
                'Raja Ampat, Papua Barat Daya',
                'Danau Toba, Sumatera Utara',
                'Pantai Kuta, Bali',
                'Kawah Ijen, Jawa Timur',
                'Air Terjun Tumpak Sewu, Jawa Timur',
                'Gunung Rinjani, Nusa Tenggara Barat',
                'Pulau Komodo, Nusa Tenggara Timur',
                'Danau Kelimutu, Nusa Tenggara Timur',
                'Pantai Uluwatu, Bali',
                'Sawah Tegalalang, Bali',
                'Gunung Merapi, DI Yogyakarta',
                'Pantai Pink, Nusa Tenggara Timur',
                'Air Terjun Sekumpul, Bali',
                'Danau Beratan, Bali',
                'Gunung Semeru, Jawa Timur',
                'Pantai Tanjung Tinggi, Bangka Belitung',
                'Lembah Harau, Sumatera Barat',
                'Danau Sentani, Papua',
                'Gunung Prau, Dieng Jawa Tengah',
                'Pantai Ora, Maluku',
            ];

            $kolom = Schema::getColumnListing('tbpost');

            foreach ($judulPost as $indeks => $judul) {
                $data = [
                    'judul_post' => $judul,
                    'isi_post' => 'Pemandangan wisata alam Indonesia: '.$judul.'.',
                    'tgl_post' => now()->toDateString(),
                    'id_kategori' => 1,
                    'status' => 1,
                    'gambar' => $daftarGambar[$indeks],
                ];

                // Hanya isi kolom yang benar-benar ada pada tabel.
                DB::table('tbpost')->insert(array_intersect_key($data, array_flip($kolom)));
            }
        }

        // Setiap baris diberi gambar wisata yang berbeda sesuai urutannya,
        // sehingga tidak ada gambar yang sama pada halaman Gambar Post.
        // Bila jumlah baris lebih dari 22, daftar gambar diulang dari awal.
        $posts = DB::table('tbpost')->orderBy('id_post')->get();
        $diperbarui = 0;

        foreach ($posts as $indeks => $post) {
            $gambarBaru = $daftarGambar[$indeks % count($daftarGambar)];

            if (($post->gambar ?? '') !== $gambarBaru) {
                DB::table('tbpost')
                    ->where('id_post', $post->id_post)
                    ->update(['gambar' => $gambarBaru]);

                $diperbarui++;
            }
        }

        $total = DB::table('tbpost')->count();
        $terisi = DB::table('tbpost')
            ->whereNotNull('gambar')
            ->where('gambar', '<>', '')
            ->count();
        $berbeda = DB::table('tbpost')->distinct()->count('gambar');

        $this->command?->info("Kolom gambar tbpost terisi {$terisi} dari {$total} baris, {$berbeda} gambar berbeda ({$diperbarui} baris diperbarui).");
    }
}

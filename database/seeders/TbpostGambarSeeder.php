<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TbpostGambarSeeder extends Seeder
{
    /**
     * Lengkapi kolom gambar pada tabel tbpost sampai terisi semua.
     *
     * Jalankan dengan:
     * php artisan db:seed --class=TbpostGambarSeeder
     */
    public function run(): void
    {
        // File gambar tersedia di folder public/images/post.
        $daftarGambar = [
            'images/post/gambar-1.jpg',
            'images/post/gambar-2.jpg',
            'images/post/gambar-3.jpg',
            'images/post/gambar-4.jpg',
            'images/post/gambar-5.jpg',
            'images/post/gambar-6.jpg',
            'images/post/gambar-7.jpg',
            'images/post/gambar-8.jpg',
        ];

        // Bila tabel masih kosong, buat data post contoh yang gambarnya
        // langsung terisi, supaya halaman gambar tidak tampil kosong.
        if (DB::table('tbpost')->count() === 0) {
            $judulPost = [
                'Mengenal Framework Laravel',
                'Routing dan Controller pada Laravel',
                'Menampilkan Data dengan Blade',
                'Migration dan Seeder Database',
                'Membuat Halaman Admin',
                'Mengelola Gambar pada Postingan',
                'Template AdminLTE untuk Dashboard',
                'CRUD Menu Navigasi',
            ];

            $kolom = Schema::getColumnListing('tbpost');

            foreach ($judulPost as $indeks => $judul) {
                $data = [
                    'judul_post' => $judul,
                    'isi_post' => 'Isi postingan tentang '.$judul.'.',
                    'tgl_post' => now()->toDateString(),
                    'id_kategori' => 1,
                    'status' => 1,
                    'gambar' => $daftarGambar[$indeks],
                ];

                // Hanya isi kolom yang benar-benar ada pada tabel.
                DB::table('tbpost')->insert(array_intersect_key($data, array_flip($kolom)));
            }
        }

        // Isi gambar untuk baris yang kolom gambarnya masih kosong atau
        // menunjuk ke file yang tidak ada di folder public.
        $posts = DB::table('tbpost')->orderBy('id_post')->get();
        $diperbarui = 0;

        foreach ($posts as $indeks => $post) {
            $gambar = trim((string) ($post->gambar ?? ''));
            $fileAda = $gambar !== ''
                && (str_starts_with($gambar, 'http://')
                    || str_starts_with($gambar, 'https://')
                    || file_exists(public_path($gambar)));

            if (! $fileAda) {
                DB::table('tbpost')
                    ->where('id_post', $post->id_post)
                    ->update(['gambar' => $daftarGambar[$indeks % count($daftarGambar)]]);

                $diperbarui++;
            }
        }

        $total = DB::table('tbpost')->count();
        $terisi = DB::table('tbpost')
            ->whereNotNull('gambar')
            ->where('gambar', '<>', '')
            ->count();

        $this->command?->info("Kolom gambar tbpost terisi {$terisi} dari {$total} baris ({$diperbarui} baris diperbarui).");
    }
}

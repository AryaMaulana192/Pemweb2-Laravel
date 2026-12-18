<?php

namespace Tests\Feature;

use App\Models\TbKategoriWisata;
use App\Models\Tbwisata;
use App\Models\User;
use Database\Seeders\WisataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WisataTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_wisata_page(): void
    {
        $this->get('/wisata')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_crud_wisata(): void
    {
        $kategori = TbKategoriWisata::create(['kategori' => 'Gunung']);
        $user = User::factory()->create();

        // Tambah
        $this->actingAs($user)->post('/wisata/tambah_simpan', [
            'nama_wisata' => 'Gunung Bromo',
            'lokasi' => 'Jawa Timur',
            'id_kategori' => $kategori->id_kategori,
            'gambar' => 'images/post/wisata-1.jpg',
        ])->assertRedirect('/wisata');
        $this->assertDatabaseHas('tbwisata', ['nama_wisata' => 'Gunung Bromo']);

        $wisata = Tbwisata::first();

        // Daftar menampilkan wisata beserta kategorinya
        $this->actingAs($user)->get('/wisata')
            ->assertOk()
            ->assertSee('Menu Wisata')
            ->assertSee('Gunung Bromo')
            ->assertSee('Gunung');

        // Edit
        $this->actingAs($user)->post('/wisata/edit_simpan', [
            'id' => $wisata->id_wisata,
            'nama_wisata' => 'Gunung Bromo Tengger',
            'lokasi' => 'Probolinggo, Jawa Timur',
            'id_kategori' => $kategori->id_kategori,
            'gambar' => 'images/post/wisata-1.jpg',
        ])->assertRedirect('/wisata');
        $this->assertDatabaseHas('tbwisata', ['nama_wisata' => 'Gunung Bromo Tengger']);

        // Hapus
        $this->actingAs($user)->get('/wisata/hapus?id='.$wisata->id_wisata)
            ->assertRedirect('/wisata');
        $this->assertDatabaseMissing('tbwisata', ['id_wisata' => $wisata->id_wisata]);
    }

    public function test_wisata_seeder_fills_categories_and_destinations(): void
    {
        $this->seed(WisataSeeder::class);

        $this->assertSame(5, TbKategoriWisata::count());
        $this->assertSame(10, Tbwisata::count());
        $this->assertSame(0, Tbwisata::whereNull('gambar')->orWhere('gambar', '')->count());
    }
}

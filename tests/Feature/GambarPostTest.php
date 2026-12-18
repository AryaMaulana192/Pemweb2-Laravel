<?php

namespace Tests\Feature;

use App\Models\Tbpost;
use App\Models\User;
use Database\Seeders\TbpostGambarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GambarPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_gambar_page(): void
    {
        $this->get('/gambar')->assertRedirect('/login');
    }

    public function test_authenticated_user_sees_only_images_from_tbpost(): void
    {
        Tbpost::create([
            'judul_post' => 'Postingan Pertama',
            'isi_post' => 'Isi postingan pertama.',
            'tgl_post' => '2026-12-18',
            'id_kategori' => 1,
            'status' => 1,
            'gambar' => 'images/post/wisata-1.jpg',
        ]);
        Tbpost::create([
            'judul_post' => 'Postingan Tanpa Gambar',
            'isi_post' => 'Isi postingan tanpa gambar.',
            'tgl_post' => '2026-12-18',
            'id_kategori' => 1,
            'status' => 1,
            'gambar' => '',
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)->get('/gambar')
            ->assertOk()
            ->assertSee('Gambar Post')
            ->assertSee('images/post/wisata-1.jpg', false)
            ->assertDontSee('Isi postingan pertama.');
    }

    public function test_seeder_fills_every_gambar_column(): void
    {
        Tbpost::create([
            'judul_post' => 'Postingan Kosong',
            'isi_post' => 'Isi postingan.',
            'tgl_post' => '2026-12-18',
            'id_kategori' => 1,
            'status' => 1,
            'gambar' => '',
        ]);

        $this->seed(TbpostGambarSeeder::class);

        $this->assertSame(0, Tbpost::whereNull('gambar')->orWhere('gambar', '')->count());
        $this->assertNotEmpty(Tbpost::first()->gambar);
        $this->assertSame(Tbpost::count(), Tbpost::distinct()->count('gambar'));
    }
}

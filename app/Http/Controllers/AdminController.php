<?php

namespace App\Http\Controllers;

use App\Models\Tbmenu;
use App\Models\Tbpost;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('dashboard');
    }

    public function page1()
    {
        return view('page1');
    }

    public function page2()
    {
        return view('page2');
    }

    // Daftar menu navigasi (tabel tbmenu)
    public function menunav()
    {
        $menus = Tbmenu::with('indukMenu')->orderBy('id_menu')->get();

        return view('menunav', compact('menus'));
    }

    // Form tambah menu baru
    public function menunav_tambah()
    {
        // Pilihan induk: hanya menu tingkat atas (id_induk = 0)
        $indukOptions = Tbmenu::where('id_induk', 0)->orderBy('urutan')->get();

        return view('menunav_tambah', compact('indukOptions'));
    }

    // Simpan menu baru
    public function menunav_tambah_simpan(Request $request)
    {
        $data = $request->validate([
            'menu' => 'required|string|max:255',
            'link' => 'nullable|string|max:255',
            'urutan' => 'required|integer|min:0',
            'id_induk' => 'nullable|integer|min:0',
            'target' => 'nullable|string|max:20',
        ]);

        // Tanpa induk disimpan sebagai 0, sesuai isi tabel yang sudah ada.
        $data['id_induk'] = (int) ($data['id_induk'] ?? 0);

        // Kolom link/target di tabel TIDAK boleh NULL (yang kosong di
        // phpMyAdmin itu string kosong, bukan NULL). Laravel mengubah
        // input kosong jadi null, jadi kembalikan ke string kosong.
        $data['link'] = $data['link'] ?? '';
        $data['target'] = $data['target'] ?? '';

        Tbmenu::create($data);

        return redirect('/menunav')->with('sukses', 'Menu baru berhasil ditambahkan.');
    }

    // Form edit menu
    public function menunav_edit(Request $request)
    {
        $menu = Tbmenu::findOrFail($request->id);

        // Pilihan induk: menu tingkat atas, kecuali dirinya sendiri
        $indukOptions = Tbmenu::where('id_induk', 0)
            ->where('id_menu', '!=', $menu->id_menu)
            ->orderBy('urutan')
            ->get();

        return view('menunav_edit', compact('menu', 'indukOptions'));
    }

    // Simpan hasil edit menu
    public function menunav_edit_simpan(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer|exists:tbmenu,id_menu',
            'menu' => 'required|string|max:255',
            'link' => 'nullable|string|max:255',
            'urutan' => 'required|integer|min:0',
            'id_induk' => 'nullable|integer|min:0',
            'target' => 'nullable|string|max:20',
        ]);

        $data['id_induk'] = (int) ($data['id_induk'] ?? 0);

        // Kolom link/target di tabel TIDAK boleh NULL (lihat komentar
        // di menunav_tambah_simpan).
        $data['link'] = $data['link'] ?? '';
        $data['target'] = $data['target'] ?? '';

        $menu = Tbmenu::findOrFail($data['id']);
        $menu->update($data);

        return redirect('/menunav')->with('sukses', 'Menu berhasil diubah.');
    }

    // Hapus menu
    public function menunav_hapus(Request $request)
    {
        $menu = Tbmenu::findOrFail($request->id);

        // Sub-menu yang induknya menu ini jadi menu tingkat atas (id_induk = 0)
        Tbmenu::where('id_induk', $menu->id_menu)->update(['id_induk' => 0]);

        $menu->delete();

        return redirect('/menunav')->with('sukses', 'Menu berhasil dihapus.');
    }

    // Halaman admin yang hanya menampilkan gambar dari tabel tbpost
    public function gambar()
    {
        $posts = Tbpost::query()
            ->whereNotNull('gambar')
            ->where('gambar', '<>', '')
            ->orderBy('id_post')
            ->get(['id_post', 'judul_post', 'gambar']);

        return view('gambar', compact('posts'));
    }
}

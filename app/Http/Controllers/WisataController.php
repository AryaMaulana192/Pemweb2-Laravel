<?php

namespace App\Http\Controllers;

use App\Models\Tbwisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WisataController extends Controller
{
    // Daftar destinasi wisata (tabel tbwisata) beserta kategorinya.
    // Polanya sama dengan daftar subbidang sebelumnya.
    public function wisata()
    {
        $wisatas = Tbwisata::with('kategoriWisata')->orderBy('id_wisata')->get();

        return view('wisata', compact('wisatas'));
    }

    // Form tambah destinasi wisata baru
    public function wisata_tambah()
    {
        // Pilihan kategori diambil dari tbkategori_wisata.
        $indukOptions = DB::table('tbkategori_wisata')->orderBy('id_kategori')->get();

        return view('wisata_tambah', compact('indukOptions'));
    }

    // Simpan destinasi wisata baru
    public function wisata_tambah_simpan(Request $request)
    {
        $data = $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'id_kategori' => 'required|integer|exists:tbkategori_wisata,id_kategori',
            'gambar' => 'nullable|string|max:255',
        ]);

        Tbwisata::create($data);

        return redirect('/wisata')->with('sukses', 'Destinasi wisata baru berhasil ditambahkan.');
    }

    // Form edit destinasi wisata
    public function wisata_edit(Request $request)
    {
        $wisata = Tbwisata::findOrFail($request->id);

        $indukOptions = DB::table('tbkategori_wisata')->orderBy('id_kategori')->get();

        return view('wisata_edit', compact('wisata', 'indukOptions'));
    }

    // Simpan hasil edit destinasi wisata
    public function wisata_edit_simpan(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer|exists:tbwisata,id_wisata',
            'nama_wisata' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'id_kategori' => 'required|integer|exists:tbkategori_wisata,id_kategori',
            'gambar' => 'nullable|string|max:255',
        ]);

        $wisata = Tbwisata::findOrFail($data['id']);
        $wisata->update($data);

        return redirect('/wisata')->with('sukses', 'Destinasi wisata berhasil diubah.');
    }

    // Hapus destinasi wisata
    public function wisata_hapus(Request $request)
    {
        $wisata = Tbwisata::findOrFail($request->id);
        $wisata->delete();

        return redirect('/wisata')->with('sukses', 'Destinasi wisata berhasil dihapus.');
    }
}

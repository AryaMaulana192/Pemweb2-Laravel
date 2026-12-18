@extends('layouts.admin')

@section('title', 'Menu Wisata')
@section('page-title', 'Menu Wisata')

@section('content')
    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <a href="{{ url('/wisata/tambah') }}" class="btn btn-primary mb-3">Baru</a>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Wisata</th>
                <th>Lokasi</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($wisatas as $wisata)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if ($wisata->gambar)
                        <img src="{{ asset($wisata->gambar) }}" alt="{{ $wisata->nama_wisata }}"
                             class="rounded" style="width: 96px; aspect-ratio: 4 / 3; object-fit: cover;">
                    @endif
                </td>
                <td>{{ $wisata->nama_wisata }}</td>
                <td>{{ $wisata->lokasi }}</td>
                <td>{{ $wisata->kategoriWisata?->kategori ?? '-' }}</td>
                <td>
                    <a href="{{ url('/wisata/edit?id=' . $wisata->id_wisata) }}">Edit</a> |
                    <a href="{{ url('/wisata/hapus?id=' . $wisata->id_wisata) }}"
                       onclick="return confirm('Yakin hapus destinasi wisata ini?')">Hapus</a>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada destinasi wisata. Klik tombol Baru untuk menambah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@extends('layouts.admin')

@section('title', 'Gambar Post')
@section('page-title', 'Gambar Post')

@section('content')
    @if ($posts->isEmpty())
        <div class="alert alert-warning">
            Belum ada gambar. Jalankan seeder TbpostGambarSeeder untuk mengisi kolom gambar pada tabel tbpost.
        </div>
    @else
        {{-- Halaman ini hanya menampilkan gambar dari tabel tbpost. --}}
        <div class="row g-3">
            @foreach ($posts as $post)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ asset($post->gambar) }}" target="_blank" rel="noopener">
                        <img src="{{ asset($post->gambar) }}"
                             alt="{{ $post->judul_post }}"
                             class="img-fluid rounded shadow-sm w-100"
                             style="aspect-ratio: 4 / 3; object-fit: cover;"
                             loading="lazy">
                    </a>
                </div>
            @endforeach
        </div>
    @endif
@endsection

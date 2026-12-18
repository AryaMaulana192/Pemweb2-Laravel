@extends('layouts.admin')

@section('title', 'Tambah Wisata')
@section('page-title', 'Tambah Wisata')

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Tambah Destinasi Wisata</h3>
        </div>

        <form action="{{ url('/wisata/tambah_simpan') }}" method="POST">
            @csrf
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group mb-3">
                    <label for="nama_wisata">Nama Wisata</label>
                    <input type="text" name="nama_wisata" id="nama_wisata" class="form-control"
                           value="{{ old('nama_wisata') }}" placeholder="Contoh: Gunung Bromo" required>
                </div>

                <div class="form-group mb-3">
                    <label for="lokasi">Lokasi</label>
                    <input type="text" name="lokasi" id="lokasi" class="form-control"
                           value="{{ old('lokasi') }}" placeholder="Contoh: Jawa Timur" required>
                </div>

                <div class="form-group mb-3">
                    <label for="id_kategori">Kategori</label>
                    <select name="id_kategori" id="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($indukOptions as $induk)
                            <option value="{{ $induk->id_kategori }}" {{ old('id_kategori') == $induk->id_kategori ? 'selected' : '' }}>
                                {{ $induk->kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="gambar">Gambar</label>
                    <input type="text" name="gambar" id="gambar" class="form-control"
                           value="{{ old('gambar') }}" placeholder="Contoh: images/post/wisata-1.jpg">
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ url('/wisata') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

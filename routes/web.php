<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CobaController;
use App\Http\Controllers\UasController;
use App\Http\Controllers\WisataController;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("welcome"); // view(folder) 'welcome'(file)
});

Route::get("/coba", function () {
    return view("coba");
});


Route::get("/about", [BlogController::class, "about"])->middleware("guest");
Route::get("/login", [LoginController::class, "index"])
    ->middleware("guest")
    ->name("login");
Route::post("/login", [LoginController::class, "login"])->middleware("guest");

// Logout
Route::post("/logout", [LoginController::class, "logout"])->middleware("auth");

// Halaman yang harus login
Route::middleware("auth")->group(function () {
    Route::get("/dashboard", [AdminController::class, "dashboard"])->name("dashboard");
    Route::get("/page1", [AdminController::class, "page1"])->name("page1");
    Route::get("/page2", [AdminController::class, "page2"])->name("page2");

    // CRUD menu navigasi (tabel tbmenu) — Praktikum 7
    Route::get('/menunav', [AdminController::class, 'menunav']);
    Route::get('/menunav/tambah', [AdminController::class, 'menunav_tambah']);
    Route::post('/menunav/tambah_simpan', [AdminController::class, 'menunav_tambah_simpan']);
    Route::get('/menunav/edit', [AdminController::class, 'menunav_edit']);
    Route::post('/menunav/edit_simpan', [AdminController::class, 'menunav_edit_simpan']);
    Route::get('/menunav/hapus', [AdminController::class, 'menunav_hapus']);

    //Prak 8
    Route::get('/laporan', [CobaController::class, 'laporan']);
    Route::get("/home", [BlogController::class, "index"]);

    Route::get("/post", function () {
        return view("pages.post");
    });

    Route::get('/uasnav', [UasController::class, 'uasnav']);
    Route::get('/uasnav/tambah', [UasController::class, 'uasnav_tambah']);
    Route::post('/uasnav/tambah_simpan', [UasController::class, 'uasnav_tambah_simpan']);
    Route::get('/uasnav/edit', [UasController::class, 'uasnav_edit']);
    Route::post('/uasnav/edit_simpan', [UasController::class, 'uasnav_edit_simpan']);
    Route::get('/uasnav/hapus', [UasController::class, 'uasnav_hapus']);

    // Menu Wisata: CRUD destinasi wisata, pengganti Menu Subbidang
    Route::get('/wisata', [WisataController::class, 'wisata'])->name('wisata');
    Route::get('/wisata/tambah', [WisataController::class, 'wisata_tambah']);
    Route::post('/wisata/tambah_simpan', [WisataController::class, 'wisata_tambah_simpan']);
    Route::get('/wisata/edit', [WisataController::class, 'wisata_edit']);
    Route::post('/wisata/edit_simpan', [WisataController::class, 'wisata_edit_simpan']);
    Route::get('/wisata/hapus', [WisataController::class, 'wisata_hapus']);

    // Tugas 5: halaman admin yang hanya menampilkan gambar dari tbpost
    Route::get('/gambar', [AdminController::class, 'gambar'])->name('gambar');
});

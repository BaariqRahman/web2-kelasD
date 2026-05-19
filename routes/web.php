<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BukuController;

Route::get('/', function () {
    //return view('layouts.template');
    return redirect('/beranda');
});

Route::get('/beranda', function () {
    return view('pages.beranda');
});

Route::get('/profil', function () {
    return view('pages.profil');
});

Route::get('/produk', function () {
    return view('pages.produk');
});

Route::get('/tentang-kami', function () {
    return view('pages.tentang-kami');
});

Route::get('/buku', [BukuController::class, 'index'])->name('buku');

// CREATE
Route::get('/create', [BukuController::class, 'create'])->name('form-create');
Route::post('/store', [BukuController::class, 'store'])->name('store');

// READ DETAIL DATA
Route::get('/show/{id}/detail-buku', [BukuController::class, 'show'])->name('detail-buku');

// UPDATE DATA
Route::get('/edit/{id}/form-buku', [BukuController::class, 'edit'])->name('edit-buku');
Route::put('/update/{id}/update-buku', [BukuController::class, 'update'])->name('update-buku');

Route::delete('/destroy{id}/delete-buku', [BukuController::class, 'destroy'])->name('delete-buku');
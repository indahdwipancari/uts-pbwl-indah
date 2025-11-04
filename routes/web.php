<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sinilah Anda dapat mendaftarkan route web untuk aplikasi Anda.
|
*/

// --- 1. ROUTE HOME (Soal 1 & 2) ---
// Akses URL utama: /
Route::get('/', function () {
    // Memanggil tampilan 'home' (resources/views/home.blade.php)
    return view('home'); 
});

// --- 2. ROUTE PRODUK (Soal 3) ---
// Akses URL: /produk
Route::get('/produk', function () {
    // Data array produk dikirim ke view (Sesuai instruksi soal 3)
    $data_produk = [
        [
            'kode' => 'BRG001', 
            'nama' => 'Pena', 
            'jenis' => 'Alat tulis', 
            'harga' => 20000
        ],
        [
            'kode' => 'BRG002', 
            'nama' => 'Buku', 
            'jenis' => 'Alat tulis', 
            'harga' => 15000
        ],
    ];

    // Mengirim data array ke tampilan 'produk'
    return view('produk', compact('data_produk')); 
});

// --- 3. ROUTE FORM TAMBAH PRODUK (Soal 4 & 5) ---
// Akses URL: /produk/tambah
Route::get('/produk/tambah', function () {
    
    // Data array jenis produk dikirim ke view (Sesuai instruksi soal 5)
    $jenis_produk = [
        'Alat tulis',
        'Elektronik',
        'Sembako',
    ];

    // Mengirim data jenis produk ke tampilan 'form_produk'
    return view('form_produk', compact('jenis_produk')); 
});
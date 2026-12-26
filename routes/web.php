<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/portofolio', 'pages.portofolio')->name('portofolio');
Route::view('/contact', 'pages.contact')->name('contact');
Route::get('/portofolio/{slug}', function (string $slug) {
    $data   = require resource_path('menu/portofolio.php');
    $proyek = array_values($data['proyek'] ?? []);

    // Cari proyek yang slug judulnya cocok dengan URL
    $i = collect($proyek)->search(fn ($p) => \Illuminate\Support\Str::slug($p['judul']) === $slug);
    abort_if($i === false, 404);

    $total = count($proyek);

    return view('pages.show', [
        'p'     => $proyek[$i],
        'no'    => $i + 1,
        'total' => $total,
        'prev'  => $proyek[($i - 1 + $total) % $total],
        'next'  => $proyek[($i + 1) % $total],
    ]);
})->name('portofolio.show');
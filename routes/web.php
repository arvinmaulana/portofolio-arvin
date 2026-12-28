<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/portofolio', 'pages.portofolio')->name('portofolio');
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

// Halaman Contact + daftar komentar
Route::get('/contact', fn () => view('pages.contact', [
    'komentar' => \Illuminate\Support\Facades\DB::table('comments')->latest()->get(),
]))->name('contact');

// Kirim pesan pribadi
Route::post('/contact', function (\Illuminate\Http\Request $request) {
    $data = $request->validateWithBag('pesan', [
        'nama'  => 'required|string|max:60',
        'email' => 'required|email|max:255',
        'pesan' => 'required|string|max:500',
    ]);

    \Illuminate\Support\Facades\DB::table('messages')
        ->insert($data + ['created_at' => now(), 'updated_at' => now()]);

    return back()->with('sukses', 'Message sent.');
})->middleware('throttle:5,1')->name('contact.kirim');

// Kirim komentar
Route::post('/comment', function (\Illuminate\Http\Request $request) {
    $data = $request->validateWithBag('komentar', [
        'komentar_nama' => 'required|string|max:60',
        'komentar_isi'  => 'required|string|max:500',
    ]);

    \Illuminate\Support\Facades\DB::table('comments')->insert([
        'nama'       => $data['komentar_nama'],
        'isi'        => $data['komentar_isi'],
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect(route('contact').'#komentar');
})->middleware('throttle:5,1')->name('komentar.kirim');

// Ganti bahasa
Route::get('/lang/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return back();
})->whereIn('locale', ['en', 'id'])->name('bahasa');
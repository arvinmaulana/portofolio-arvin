<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/projects', 'pages.projects')->name('projects');
Route::view('/contact', 'pages.contact')->name('contact');
Route::get('/projects/{slug}', function (string $slug) {
    $project = config("portofolio.projects.$slug");
    abort_unless($project, 404);

    return view('pages.show', compact('project'));
})->name('projects.show');
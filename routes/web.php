<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login'); // langsung masuk ke halaman login saat buka /
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/dashboard', function () {
    return view('dashboard'); // pastikan file resources/views/dashboard.blade.php ada
})->name('dashboard');

Route::get('/domisili', function () {
    return view('forms.domisili');
})->name('form.domisili');

Route::get('/kematian', function () {
    return view('forms.kematian');
});

Route::get('/pernikahan', function () {
    return view('forms.pernikahan');
});
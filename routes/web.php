<?php

use App\Livewire\PostList;
use App\Livewire\PostShow;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Halaman Depan Blog)
|--------------------------------------------------------------------------
*/

// Akses web pertama kali langsung dialihkan ke blog
Route::redirect('/', '/blog')->name('home');

// Rute untuk halaman daftar artikel
Route::get('/blog', PostList::class)->name('blog.index');

// Rute untuk halaman baca artikel (harus di bawah /blog)
Route::get('/blog/{post:slug}', PostShow::class)->name('blog.show');

// Rute untuk berhenti berlangganan (Unsubscribe)
Route::get('/unsubscribe/{token}', function ($token) {
    $subscriber = Subscriber::where('token', $token)->firstOrFail();
    $subscriber->delete();

    return view('unsubscribe');
})->name('unsubscribe');

/*
|--------------------------------------------------------------------------
| Admin Routes (Hanya bisa diakses kalau sudah login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');

    // Rute Posts menggunakan Livewire
    Route::livewire('/posts', 'pages::posts.index')->name('posts.index');
    Route::livewire('/posts/create', 'pages::posts.create')->name('posts.create');
    Route::livewire('/posts/{post}/edit', 'pages::posts.edit')->name('posts.edit');

    // Rute Users
    Route::livewire('/users', 'pages::users.index')->name('users.index');
    Route::livewire('/users/create', 'pages::users.create')->name('users.create');
    Route::livewire('/users/{user}/edit', 'pages::users.edit')->name('users.edit');
});

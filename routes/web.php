<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\KategoriBeritaController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\ProfileSekolahController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BeritaController as PublicBeritaController;


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Auth::routes([
    'register' => false,
    'password.email' => false,
    'password.request' => false,
]);


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [
            DashboardController::class,
            'index'
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Profile Sekolah
        |--------------------------------------------------------------------------
        | Hanya satu profile sekolah.
        | Tidak ada create, store, atau delete.
        |--------------------------------------------------------------------------
        */

        Route::get('/profile', [
            ProfileSekolahController::class,
            'edit'
        ])->name('profile.edit');

        Route::put('/profile', [
            ProfileSekolahController::class,
            'update'
        ])->name('profile.update');


        /*
        |--------------------------------------------------------------------------
        | Kategori Berita
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'kategori-berita',
            KategoriBeritaController::class
        )->except(['show']);


        /*
        |--------------------------------------------------------------------------
        | Berita
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'berita',
            AdminBeritaController::class
        )
        ->except(['show'])
        ->parameters([
            'berita' => 'berita',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Slider
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'slider',
            SliderController::class
        )->except(['show']);

    });


/*
|--------------------------------------------------------------------------
| Public / Frontend Routes
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', [
    HomeController::class,
    'index'
])->name('home');


/*
|--------------------------------------------------------------------------
| Profile Sekolah
|--------------------------------------------------------------------------
*/

Route::get('/profile', [
    ProfileSekolahController::class,
    'user'
])->name('profile.user');


/*
|--------------------------------------------------------------------------
| Berita
|--------------------------------------------------------------------------
*/

// Daftar berita
Route::get('/berita', [
    PublicBeritaController::class,
    'index'
])->name('berita.index');

// Detail berita berdasarkan slug
Route::get('/berita/{slug}', [
    PublicBeritaController::class,
    'show'
])->name('berita.show');

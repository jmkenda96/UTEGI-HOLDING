<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PartnerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\ImageController;
use Illuminate\Support\Facades\Auth;


Route::view('/', 'home')->name('home');

Route::view('/about', 'about')->name('about');

Route::view('/operations', 'operations')->name('operations');

Route::view('/sustainability', 'sustainability')->name('sustainability');

Route::view('/partnerships', 'partnerships')->name('partnerships');

Route::view('/projects', 'projects')->name('projects');

Route::view('/contact', 'contact')->name('contact');

Route::post('/contact', [ContactController::class, 'sendMail'])->name('contact.store');

Route::post('/partner-store', [PartnerController::class, 'sendMail'])->name('partner-store');

Route::view('/gallery', 'gallery')->name('gallery');


Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');


Route::view('/login', 'login')->name('login');

Route::post('/login-submit', [LoginController::class, 'login'])->name('login-submit');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('images', ImageController::class);
    Route::resource('images', ImageController::class);

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});


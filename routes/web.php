<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\PhotoController;

Route::get('/',function() {
    if(session()->has('guest_id')){
        return redirect('/home');
    }
    return view('welcome');
});

Route::post('/join', [GuestController::class, 'join'])->name('join');

Route::middleware('guest.session')->group(function() {

    Route::get('/home', [PhotoController::class, 'home'])->name('home');
    Route::get('/camera', [PhotoController::class, 'camera'])->name('camera');
    Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
    Route::get('/album', [PhotoController::class, 'album'])->name('album');
    Route::get('/photos/{photo}', [PhotoController::class, 'show'])->name('photos.show');
    Route::get('/photos/{photo}/download', [PhotoController::class, 'download'])->name('photos.download');
});
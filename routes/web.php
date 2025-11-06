<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CastController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/register', [AuthController::class, 'registerIndex'])->name('register.index');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');
Route::get('/welcome', [AuthController::class, 'welcomeIndex'])->name('welcome.index');
Route::get('/table', function () {
    return view('table', [
        'title' => 'Table Page',
        'header' => 'Table',
    ]);
})->name('table.index');
Route::get('/data-table', function () {
    return view('data-table', [
        'title' => 'Data Tables Page',
        'header' => 'Halaman Data Table',
    ]);
})->name('data-table.index');
Route::get('/cast', [CastController::class, 'index'])->name('cast.index');
Route::get('/cast/create', [CastController::class, 'create'])->name('cast.create');
Route::post('/cast', [CastController::class, 'store'])->name('cast.store');
Route::get('/cast/{id}', [CastController::class, 'show'])->name('cast.show');
Route::get('/cast/{id}/edit', [CastController::class, 'edit'])->name('cast.edit');
Route::put('/cast/{id}', [CastController::class, 'update'])->name('cast.update');
Route::delete('/cast/{id}', [CastController::class, 'destroy'])->name('cast.destroy');

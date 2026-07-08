<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AlatCampingController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\User\AlatController;
use App\Http\Controllers\User\SewaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('kategori', KategoriController::class);
    Route::resource('alat', AlatCampingController::class);
    Route::resource('penyewaan', PenyewaanController::class);
});

Route::middleware(['auth'])->group(function(){

    Route::get('/alat-camping',[AlatController::class,'index'])
            ->name('user.alat');

});

Route::middleware(['auth'])->group(function () {

    Route::get('/alat-camping',
        [AlatController::class,'index'])
        ->name('user.alat');

    Route::get('/sewa/{alat}',
        [SewaController::class,'create'])
        ->name('sewa.create');

    Route::post('/sewa',
        [SewaController::class,'store'])
        ->name('sewa.store');

});

Route::get('/riwayat',
    [SewaController::class,'riwayat'])
    ->name('riwayat');

require __DIR__.'/auth.php';

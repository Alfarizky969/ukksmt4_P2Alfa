<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AdminController;
Route::get('/admin' , [AdminController::Class , 'index'])->name('admin');

use App\Http\Controllers\OwnerController;
Route::get('/owner', [OwnerController::class, 'index'])->name('owner.index');
Route::post('/owner', [OwnerController::class, 'store'])->name('owner.store');
Route::delete('/owner/{id}', [OwnerController::class, 'destroy'])->name('owner.destroy');


Route::get('/dashboard', function () {
    return view('index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';




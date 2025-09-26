<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;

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

Route::post('/add',[TaskController::class,'index'])->name('task.store');
Route::get('/dashboard',[TaskController::class,'show'])->name('task.show');
Route::get('/edit/{id}',[TaskController::class, 'edit'])->name('task.edit');
Route::put('/update/{id}',[TaskController::class, 'update'])->name('task.update');
Route::get('/delete/{id}',[TaskController::class, 'delete'])->name('task.delete');

// Route::post('/store',[])

require __DIR__.'/auth.php';

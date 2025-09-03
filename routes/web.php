<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard',[ChatController::class,"index"])->middleware(['auth', 'verified'])->name('dashboard');

Route::get('chat',[ChatController::class,"chat"])->middleware(['auth', 'verified'])->name('chat');

Route::get('privatechat/{id}',[ChatController::class,"privatechat"])->middleware(['auth', 'verified'])->name('privatechat');

Route::get('/message/{friend}',[ChatController::class,"ChatMessage"])->middleware(['auth', 'verified'])->name('chatmessage');

Route::Post('/message/{friend}',[ChatController::class,"SendMessage"])->middleware(['auth', 'verified'])->name('sendmessage');
Route::get('/edit/{id}',[UserController::Class,"editUser"])->name('edit.user');
/*
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

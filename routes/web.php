<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AdminController;
use App\Http\Controllers\VoteController;

// Pemilih
Route::get('/', [VoteController::class, 'index'])->name('vote.index');
Route::post('/check-token', [VoteController::class, 'checkToken'])->name('vote.check');
Route::get('/vote/{token}', [VoteController::class, 'show'])->name('vote.show');
Route::post('/vote/{token}', [VoteController::class, 'store'])->name('vote.store');
Route::get('/thanks', [VoteController::class, 'thanks'])->name('vote.thanks');

// Admin

Route::get('/admin/suara', [AdminController::class, 'suara'])->name('admin.suara');
Route::get('/admin/tokens', [AdminController::class, 'tokens'])->name('admin.tokens');
Route::post('/admin/tokens/generate', [AdminController::class, 'generateToken'])->name('admin.tokens.generate');
Route::post('/admin/tokens/delete', [AdminController::class, 'deleteAllTokens'])->name('admin.tokens.delete');
Route::get('/admin/tokens/download', [AdminController::class, 'downloadTokens'])->name('admin.tokens.download');
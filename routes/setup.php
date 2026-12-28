<?php

use App\Http\Controllers\SetupController;
use App\Http\Controllers\StorageFileController;
use Illuminate\Support\Facades\Route;

Route::get('/run-setup', SetupController::class)->name('setup');

// Serves uploaded files when the public/storage link is missing (hosts that block symlinks).
// When the link exists the web server delivers files directly and this route is never reached.
Route::get('/storage/{path}', StorageFileController::class)->where('path', '.*')->name('storage.fallback');

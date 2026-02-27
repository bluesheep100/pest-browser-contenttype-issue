<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::post('/test-file-upload', [TestController::class, 'testFile'])->name('test-file-upload');

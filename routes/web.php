<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\WhisperController;

Route::get('/', [WhisperController::class, 'index'])->name('whisper.index');
Route::post('/whisper', [WhisperController::class, 'transcribe'])->name('whisper.transcribe');
Route::get('/whisper/download/{filename}', [WhisperController::class, 'download'])->name('whisper.download');
Route::view('/about', 'about')->name('about');

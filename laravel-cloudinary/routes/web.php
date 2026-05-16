<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CloudinaryController;

/*
|--------------------------------------------------------------------------
| Cloudinary Demo Routes
|--------------------------------------------------------------------------
*/

// Show upload form
Route::get('/cloudinary-upload', [CloudinaryController::class, 'showForm'])
    ->name('cloudinary.form');

// Upload image
Route::post('/cloudinary/upload', [CloudinaryController::class, 'uploadImage'])
    ->name('cloudinary.upload');

// Upload video
Route::post('/cloudinary/upload-video', [CloudinaryController::class, 'uploadVideo'])
    ->name('cloudinary.upload.video');

// Transform image (returns transformed URL)
Route::get('/cloudinary/transform', [CloudinaryController::class, 'transformImage'])
    ->name('cloudinary.transform');

// Delete asset
Route::delete('/cloudinary/delete', [CloudinaryController::class, 'deleteAsset'])
    ->name('cloudinary.delete');

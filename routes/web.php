<?php
use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\CommunitiesController;
use App\Http\Controllers\GalleryImageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
Route::resource('tag', TagController::class);
Route::resource('communities', CommunitiesController::class);
Route::get('/activities', [ActivitiesController::class, 'index']);
Route::resource('gallery_image', GalleryImageController::class);
Route::get('/', function () {
    return view('welcome');
});

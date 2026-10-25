<?php
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\Community_postController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function() {
    return view('hello', ['title' => 'Hello World!']);
});

Route::get('/users', [UserController::class, 'index']);
Route::get('/user/{id}', [UserController::class, 'show']);

Route::get('/communities', [CommunityController::class, 'index']);
Route::get('/community/{id}', [CommunityController::class, 'show']);

Route::get('/messages', [MessageController::class, 'index']);
Route::get('/message/{id}', [MessageController::class, 'show']);

Route::get('/community_posts', [Community_postController::class, 'index']);
Route::get('/community_post/{id}', [Community_postController::class, 'show']);
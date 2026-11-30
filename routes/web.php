<?php
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\Community_postController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function() {
    return view('hello', ['title' => 'Hello World!']);
});

////////////////////////////////
//            USER            //
////////////////////////////////

Route::get('/user/create', [UserController::class,'create']);
Route::post('/user', [UserController::class,'store']);
Route::get('/user/edit/{id}', [UserController::class,'edit'])->middleware('auth');
Route::post('/user/update/{id}', [UserController::class,'update'])->middleware('auth');
Route::get('user/destroy/{id}', [UserController::class,'destroy'])->middleware('auth');

Route::get('/users', [UserController::class, 'index']);
Route::get('/user/{id}', [UserController::class, 'show']);

////////////////////////////////
//          COMMUNITY         //
////////////////////////////////

Route::get('/communities', [CommunityController::class, 'index']);
Route::get('/community/{id}', [CommunityController::class, 'show']);

////////////////////////////////
//           MESSAGE          //
////////////////////////////////

Route::get('/message/create', [MessageController::class, 'create'])->middleware('auth');
Route::post('/message', [MessageController::class,'store']);
Route::get('/message/edit/{id}', [MessageController::class,'edit'])->middleware('auth');
Route::post('/message/update/{id}', [MessageController::class,'update'])->middleware('auth');
Route::get('/message/destroy/{id}', [MessageController::class,'destroy'])->middleware('auth');

Route::get('/messages', [MessageController::class, 'index']);
Route::get('/message/{id}', [MessageController::class, 'show']);

////////////////////////////////
//       COMMUNITY_POST       //
////////////////////////////////

Route::get('/community_posts', [Community_postController::class, 'index']);
Route::get('/community_post/{id}', [Community_postController::class, 'show']);

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::get('/logout', [LoginController::class, 'logout']);
Route::post('/auth', [LoginController::class, 'aunthenticate']);
Route::get('/error', function() {
    return view('error', ['message' => session('message')]);
});
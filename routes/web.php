<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PostController;

Route::get('/', function () {
	if (Auth::check()) {
		return view('dashboard');
	}
	return view('layouts.guest');
})->name('home');

Route::get('/dashboard', function () {
	if (Auth::check()) {
		return view('dashboard');
	}
	return redirect('/');
})->name('dashboard');

Route::middleware('auth')->group(function () {
	Route::get('/profile', [ProfileController::class, 'viewProfile'])->name('profile.viewProfile');
	Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
	Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
	Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

	Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

	Route::get('/posts', [PostController::class, 'getAllPosts'])->name('posts.all');
	Route::post('/posts/create', [PostController::class, 'createPost'])->name('posts.create');
});

require __DIR__ . '/auth.php';

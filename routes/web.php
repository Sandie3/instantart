<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
	if (Auth::check()) {
		return app(DashboardController::class)->index();
	}
	return app(GuestController::class)->index();
})->name('home');

Route::get('/dashboard', function () {
	if (Auth::check()) {
		return app(DashboardController::class)->index();
	}
	return redirect('/');
})->name('dashboard');

// Route::get('/pulse', function () {
// 		return view('vendor.pulse.dashboard');
// });

Route::middleware('auth')->group(function () {
	// Profile Routes
	Route::get('/user/{userId}', [ProfileController::class, 'viewProfile'])->name('profile.viewProfile');
	Route::get('/user/{userId}/edit', [ProfileController::class, 'edit'])->name('profile.edit');
	Route::patch('/user/{userId}', [ProfileController::class, 'update'])->name('profile.update');
	Route::delete('/user/{userId}', [ProfileController::class, 'destroy'])->name('profile.destroy');

	Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

	Route::get('/posts', [PostController::class, 'getAllPosts'])->name('posts.all');
	Route::post('/posts/create', [PostController::class, 'createPost'])->name('posts.create');
});

require __DIR__ . '/auth.php';

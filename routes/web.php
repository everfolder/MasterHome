<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\ExecutorProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/executors', [ExecutorProfileController::class, 'index'])->name('executors');
Route::get('/executors/{id}', [ExecutorProfileController::class, 'show'])->name('executors.show');
Route::get('/how', [PageController::class, 'how'])->name('how');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::post('/contacts', [ContactMessageController::class, 'store'])->name('contact.store');

Route::get('/registration', [PageController::class, 'registration'])->name('registration');
Route::post('/registration', [UserController::class, 'register'])->name('register');

Route::get('/auth', [PageController::class, 'auth'])->name('auth');
Route::post('/auth', [UserController::class, 'login'])->name('login');

Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/cabinet', [PageController::class, 'cabinet'])->name('cabinet');
Route::get('/admin', [PageController::class, 'admin'])->name('admin');

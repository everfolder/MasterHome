<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\ExecutorProfileController;
use App\Http\Controllers\ExecutorServiceController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubcategoryController;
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
Route::post('/cabinet/profile', [ExecutorProfileController::class, 'saveProfile'])->name('cabinet.profile.save');
Route::post('/cabinet/services', [ExecutorServiceController::class, 'store'])->name('cabinet.services.store');
Route::delete('/cabinet/services/{id}', [ExecutorServiceController::class, 'destroy'])->name('cabinet.services.destroy');

Route::get('/admin', [PageController::class, 'admin'])->name('admin');
Route::get('/admin/categories', [CategoryController::class, 'adminIndex'])->name('admin.categories');
Route::post('/admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
Route::post('/admin/categories/{id}/toggle', [CategoryController::class, 'toggle'])->name('admin.categories.toggle');
Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

Route::post('/admin/subcategories', [SubcategoryController::class, 'store'])->name('admin.subcategories.store');
Route::post('/admin/subcategories/{id}/toggle', [SubcategoryController::class, 'toggle'])->name('admin.subcategories.toggle');
Route::delete('/admin/subcategories/{id}', [SubcategoryController::class, 'destroy'])->name('admin.subcategories.destroy');

Route::get('/admin/services', [ServiceController::class, 'adminIndex'])->name('admin.services');
Route::post('/admin/services', [ServiceController::class, 'store'])->name('admin.services.store');
Route::post('/admin/services/{id}/toggle', [ServiceController::class, 'toggle'])->name('admin.services.toggle');
Route::delete('/admin/services/{id}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');

Route::get('/admin/users', [UserController::class, 'adminIndex'])->name('admin.users');
Route::post('/admin/users/{id}/toggle', [UserController::class, 'toggleBlock'])->name('admin.users.toggle');
Route::post('/admin/executors/{id}/moderate', [ExecutorProfileController::class, 'moderate'])->name('admin.executors.moderate');

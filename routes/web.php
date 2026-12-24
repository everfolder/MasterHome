<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\ExecutorProfileController;
use App\Http\Controllers\ExecutorServiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderStageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioImageController;
use App\Http\Controllers\ProposalsController;
use App\Http\Controllers\ReviewsController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketMessageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{id}', [ServiceController::class, 'show'])->name('services.show');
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
Route::post('/cabinet/user', [UserController::class, 'updateProfile'])->name('cabinet.user.update');
Route::post('/cabinet/profile', [ExecutorProfileController::class, 'saveProfile'])->name('cabinet.profile.save');
Route::post('/cabinet/portfolio', [PortfolioImageController::class, 'store'])->name('cabinet.portfolio.store');
Route::delete('/cabinet/portfolio/{id}', [PortfolioImageController::class, 'destroy'])->name('cabinet.portfolio.destroy');
Route::post('/cabinet/services', [ExecutorServiceController::class, 'store'])->name('cabinet.services.store');
Route::put('/cabinet/services/{id}', [ExecutorServiceController::class, 'update'])->name('cabinet.services.update');
Route::delete('/cabinet/services/{id}', [ExecutorServiceController::class, 'destroy'])->name('cabinet.services.destroy');

Route::post('/orders/{orderId}/proposals', [ProposalsController::class, 'store'])->name('proposals.store');
Route::post('/proposals/{id}/update', [ProposalsController::class, 'update'])->name('proposals.update');
Route::post('/proposals/{id}/withdraw', [ProposalsController::class, 'withdraw'])->name('proposals.withdraw');
Route::post('/proposals/{id}/accept', [ProposalsController::class, 'accept'])->name('proposals.accept');

Route::post('/orders/{orderId}/reviews', [ReviewsController::class, 'store'])->name('reviews.store');

Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');

Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/tickets/{id}', [TicketController::class, 'show'])->name('tickets.show');
Route::post('/tickets/{ticketId}/messages', [TicketMessageController::class, 'store'])->name('tickets.messages.store');

Route::get('/admin', [PageController::class, 'admin'])->name('admin');
Route::get('/admin/categories', [CategoryController::class, 'adminIndex'])->name('admin.categories');
Route::post('/admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
Route::put('/admin/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
Route::post('/admin/categories/{id}/toggle', [CategoryController::class, 'toggle'])->name('admin.categories.toggle');
Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

Route::post('/admin/subcategories', [SubcategoryController::class, 'store'])->name('admin.subcategories.store');
Route::post('/admin/subcategories/{id}/toggle', [SubcategoryController::class, 'toggle'])->name('admin.subcategories.toggle');
Route::delete('/admin/subcategories/{id}', [SubcategoryController::class, 'destroy'])->name('admin.subcategories.destroy');

Route::get('/admin/services', [ServiceController::class, 'adminIndex'])->name('admin.services');
Route::post('/admin/services', [ServiceController::class, 'store'])->name('admin.services.store');
Route::put('/admin/services/{id}', [ServiceController::class, 'update'])->name('admin.services.update');
Route::post('/admin/services/{id}/toggle', [ServiceController::class, 'toggle'])->name('admin.services.toggle');
Route::delete('/admin/services/{id}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');

Route::get('/admin/users', [UserController::class, 'adminIndex'])->name('admin.users');
Route::put('/admin/users/{id}', [UserController::class, 'adminUpdate'])->name('admin.users.update');
Route::post('/admin/users/{id}/toggle', [UserController::class, 'toggleBlock'])->name('admin.users.toggle');
Route::post('/admin/executors/{id}/moderate', [ExecutorProfileController::class, 'moderate'])->name('admin.executors.moderate');

Route::get('/admin/reviews', [ReviewsController::class, 'adminIndex'])->name('admin.reviews');
Route::post('/admin/reviews/{id}/toggle', [ReviewsController::class, 'toggleHide'])->name('admin.reviews.toggle');

Route::get('/admin/tickets', [TicketController::class, 'adminIndex'])->name('admin.tickets');
Route::post('/admin/tickets/{id}/status', [TicketController::class, 'updateStatus'])->name('admin.tickets.status');

Route::get('/admin/orders', [OrderController::class, 'adminIndex'])->name('admin.orders');
Route::post('/admin/orders/{id}/toggle', [OrderController::class, 'toggleBlock'])->name('admin.orders.toggle');
Route::put('/admin/orders/update/{id}', [OrderController::class, 'update'])->name('admin.orders.update');
Route::delete('/admin/orders/delete/{id}', [OrderController::class, 'destroy'])->name('admin.orders.destroy');

Route::post('/orders/create', [OrderController::class, 'create'])->name('order.create');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::put('/orders/{id}', [OrderController::class, 'update'])->name('orders.update');
Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
Route::post('/orders/{id}/send-review', [OrderController::class, 'sendToReview'])->name('orders.sendToReview');
Route::post('/orders/{id}/complete', [OrderController::class, 'complete'])->name('orders.complete');

Route::post('/orders/{orderId}/stages', [OrderStageController::class, 'store'])->name('stages.store');
Route::post('/stages/{id}/start', [OrderStageController::class, 'start'])->name('stages.start');
Route::post('/stages/{id}/update-dates', [OrderStageController::class, 'updateDates'])->name('stages.updateDates');
Route::post('/stages/{id}/submit', [OrderStageController::class, 'submit'])->name('stages.submit');
Route::post('/stages/{id}/approve', [OrderStageController::class, 'approve'])->name('stages.approve');
Route::post('/stages/{id}/reject', [OrderStageController::class, 'reject'])->name('stages.reject');

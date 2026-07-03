<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CitizenController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/pengumuman', [PublicController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicController::class, 'announcementShow'])->name('announcements.show');

Route::get('/gallery', [PublicController::class, 'gallery'])->name('gallery.index');

Route::get('/struktur', [PublicController::class, 'team'])->name('team');

Route::get('/kontak', [PublicController::class, 'contact'])->name('contact');

Route::middleware(['auth', 'verified'])->get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/about', [AdminController::class, 'about'])->name('about');

    Route::resource('/posts', PostController::class)->except('show')->middleware('permission:posts');
    Route::post('/posts/upload-image', [PostController::class, 'uploadImage'])->name('posts.upload-image')->middleware('permission:posts');
    Route::delete('/posts/{post}/images/{image}', [PostController::class, 'deleteImage'])->name('posts.images.destroy')->middleware('permission:posts');
    Route::resource('/galleries', GalleryController::class)->except('show')->middleware('permission:galleries');
    Route::resource('/citizens', CitizenController::class)->except('show')->middleware('permission:citizens');
    Route::resource('/teams', TeamController::class)->middleware('permission:teams');

    Route::middleware('permission:users')->group(function () {
        Route::resource('/users', UserController::class)->except('show');
    });

    Route::middleware('permission:categories')->group(function () {
        Route::resource('/categories', CategoryController::class)->except('show');
    });

    Route::middleware('permission:logs')->group(function () {
        Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');
    });

    Route::middleware('permission:finance_view')->group(function () {
        Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
    });

    Route::middleware('permission:finance_report')->group(function () {
        Route::get('/finance/report', [FinanceController::class, 'report'])->name('finance.report');
        Route::get('/finance/export-pdf', [FinanceController::class, 'exportPdf'])->name('finance.export-pdf');
    });

    Route::middleware('permission:finance_manage')->group(function () {
        Route::get('/finance/create', [FinanceController::class, 'create'])->name('finance.create');
        Route::post('/finance', [FinanceController::class, 'store'])->name('finance.store');
        Route::delete('/finance/{financialTransaction}', [FinanceController::class, 'destroy'])->name('finance.destroy');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

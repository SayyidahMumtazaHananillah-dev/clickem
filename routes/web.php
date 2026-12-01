<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CreatorController;
use App\Http\Controllers\PlayerController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/games/{slug}', [CatalogController::class, 'show'])->name('games.show');
Route::get('/creators/{id}', [CatalogController::class, 'creatorProfile'])->name('creators.show');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Player & Creator routes
Route::middleware(['role:player,creator,admin'])->group(function () {
    Route::get('/library', [PlayerController::class, 'library'])->name('player.library');
    Route::post('/library/play/{game}', [PlayerController::class, 'playGame'])->name('player.library.play');
    Route::delete('/library/{game}', [PlayerController::class, 'removeFromLibrary'])->name('player.library.remove');
    Route::get('/profile', [PlayerController::class, 'profile'])->name('player.profile');
    Route::get('/profile/edit', [PlayerController::class, 'editProfile'])->name('player.profile.edit');
    Route::post('/profile/edit', [PlayerController::class, 'updateProfile'])->name('player.profile.update');
    Route::get('/checkout/{slug}', [PlayerController::class, 'checkout'])->name('checkout.show');
    Route::post('/checkout/{slug}', [PlayerController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/payment/{transaction}', [PlayerController::class, 'paymentPage'])->name('payment.show');
    Route::get('/transactions', [PlayerController::class, 'transactions'])->name('player.transactions');
    Route::post('/games/{slug}/reviews', [PlayerController::class, 'storeReview'])->name('reviews.store');
    Route::post('/reports', [PlayerController::class, 'storeReport'])->name('reports.store');
    Route::get('/studio-request', [PlayerController::class, 'studioRequestForm'])->name('player.studio.form');
    Route::post('/studio-request', [PlayerController::class, 'requestCreatorStudio'])->name('player.studio.request');
});

// Creator Studio routes
Route::middleware(['role:creator,admin'])->prefix('creator')->name('creator.')->group(function () {
    Route::get('/dashboard', [CreatorController::class, 'dashboard'])->name('dashboard');
    Route::get('/games/create', [CreatorController::class, 'createGame'])->name('games.create');
    Route::get('/games/special-itch', [CreatorController::class, 'createSpecialGame'])->name('games.special');
    Route::post('/games/special-itch', [CreatorController::class, 'storeSpecialGame'])->name('games.special.store');
    Route::post('/games', [CreatorController::class, 'storeGame'])->name('games.store');
    Route::get('/games/{game}/edit', [CreatorController::class, 'editGame'])->name('games.edit');
    Route::put('/games/{game}', [CreatorController::class, 'updateGame'])->name('games.update');
    Route::get('/profile', [CreatorController::class, 'profile'])->name('profile');
    Route::post('/profile', [CreatorController::class, 'updateProfile'])->name('profile.update');
    Route::get('/reports', [CreatorController::class, 'reports'])->name('reports');
    Route::get('/transactions', [CreatorController::class, 'transactions'])->name('transactions');
    Route::post('/transactions/{transaction}/status', [CreatorController::class, 'updateTransactionStatus'])->name('transactions.status');
});

// Admin Control Center routes
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard.alias');
    Route::post('/users/{user}/status', [AdminController::class, 'updateUserStatus'])->name('users.status');
    Route::post('/reports/{report}/resolve', [AdminController::class, 'resolveReport'])->name('reports.resolve');
    Route::post('/games/{game}/moderation', [AdminController::class, 'toggleGameModeration'])->name('games.moderation');
    Route::post('/taxonomy', [AdminController::class, 'storeCategoryOrTag'])->name('taxonomy.store');
    Route::put('/taxonomy/{type}/{id}', [AdminController::class, 'updateTaxonomy'])->name('taxonomy.update');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
    Route::delete('/tags/{tag}', [AdminController::class, 'deleteTag'])->name('tags.delete');
    Route::post('/studio-requests/{user}/approve', [AdminController::class, 'approveStudioRequest'])->name('studio.approve');
    Route::post('/studio-requests/{user}/reject', [AdminController::class, 'rejectStudioRequest'])->name('studio.reject');
});

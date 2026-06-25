<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('dashboard', [
        'totalCategories' => Category::count(),
        'totalItems'      => Item::count(),
        'totalUsers'      => User::where('role', 'user')->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Category CRUD
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Item CRUD
    Route::resource('items', ItemController::class)->except(['show']);
});

// Admin only routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
});

require __DIR__ . '/auth.php';

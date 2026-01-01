<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\CryptosController;
use App\Http\Controllers\CategoryController as PublicCategoryController;
use App\Http\Controllers\CryptoNewsController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', [\App\Http\Controllers\CryptoNewsController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/admin', function () {
    if (!auth()->check() || !auth()->user()->is_admin) {
        abort(403, 'Yetkisiz erişim!');
    }

    return view('admin.dashboard');
})->middleware('auth');

require __DIR__.'/auth.php';

Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/make-admin', [UserController::class, 'makeAdmin'])->name('users.makeAdmin');
    Route::post('/users/{user}/remove-admin', [UserController::class, 'removeAdmin'])->name('users.removeAdmin');
});

Route::get('/categories', [PublicCategoryController::class, 'index'])->name('categories.public');
Route::get('/categories/{slug}', [PublicCategoryController::class, 'show'])->name('categories.show');

// Postlar
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/create', [PostController::class, 'create'])->middleware('auth')->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])->middleware('auth')->name('posts.store');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Yorumlar
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->middleware('auth')->name('comments.store');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->middleware('auth')->name('comments.destroy');

// Beğeniler
Route::post('/posts/{post}/like', [LikeController::class, 'store'])->middleware('auth')->name('posts.like');
Route::delete('/posts/{post}/like', [LikeController::class, 'destroy'])->middleware('auth')->name('posts.unlike');

// Admin post onay
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/posts', [AdminPostController::class, 'index'])->name('posts.index');
    Route::post('/posts/{post}/approve', [AdminPostController::class, 'approve'])->name('posts.approve');
    Route::delete('/posts/{post}', [AdminPostController::class, 'destroy'])->name('posts.destroy');
});

Route::get('/cryptos', [CryptosController::class, 'index'])->name('cryptos.index');

Route::get('/crypto-news', [CryptoNewsController::class, 'fetchCryptoNews'])->name('crypto.news');

// Admin kategori yönetimi
Route::prefix('admin')->middleware(['auth', 'is_admin'])->name('admin.')->group(function () {
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class)->except(['show']);
});

// Kategoriye özel admin içeriği ekleme
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('categories/{category}/add-content', [App\Http\Controllers\CategoryController::class, 'addContent'])->name('categories.addContent');
    Route::post('categories/{category}/add-content', [App\Http\Controllers\CategoryController::class, 'storeContent'])->name('categories.storeContent');
});

// AJAX ile eski kripto haberlerini çekmek için endpoint
Route::get('/api/cryptonews', function (\Illuminate\Http\Request $request) {
    $url = $request->get('next');
    if (!$url) {
        return response()->json(['results' => [], 'next' => null]);
    }
    $response = \Illuminate\Support\Facades\Http::get($url);
    $data = $response->successful() ? $response->json() : ['results' => [], 'next' => null];
    return response()->json([
        'results' => $data['results'] ?? [],
        'next' => $data['next'] ?? null,
    ]);
});

Route::view('/hakkimda', 'hakkimda')->name('hakkimda');


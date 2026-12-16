<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FriendshipController;
use App\Http\Controllers\MessageController;

// =========================
// Public Routes
// =========================

// Landing page
Route::get('/', function () {
    if (session()->has('auth_token')) {
        return redirect()->route('home');
    }
    return redirect()->route('login');
})->name('landing');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// =========================
// Protected Routes (require auth token)
// =========================

Route::middleware(['web', \App\Http\Middleware\CheckAuth::class])->group(function () {
    // Logout
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    // Home/Feed
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::post('/posts', [HomeController::class, 'postStore'])->name('posts.store');

    // Posts
    Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
    Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Comments (API-style JSON responses)
    Route::get('/posts/{postId}/comments', [CommentController::class, 'index'])->name('comments.index');
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Likes (API-style JSON responses)
    Route::post('/likes/toggle', [LikeController::class, 'toggle'])->name('likes.toggle');
    Route::get('/posts/{postId}/likes', [LikeController::class, 'index'])->name('likes.index');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/{id}', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Friends (API-style JSON responses)
    Route::get('/friends', [FriendshipController::class, 'index'])->name('friends.index');
    Route::get('/friends/pending', [FriendshipController::class, 'pending'])->name('friends.pending');
    Route::post('/friends/request', [FriendshipController::class, 'sendRequest'])->name('friends.request');
    Route::post('/friends/{id}/accept', [FriendshipController::class, 'acceptRequest'])->name('friends.accept');
    Route::post('/friends/{id}/reject', [FriendshipController::class, 'rejectRequest'])->name('friends.reject');
    Route::delete('/friends/{id}', [FriendshipController::class, 'destroy'])->name('friends.destroy');

    // Messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages');
    Route::get('/conversations', [MessageController::class, 'conversations'])->name('conversations.index');
    Route::get('/conversations/{conversationId}/messages', [MessageController::class, 'messages'])->name('conversations.messages');
    Route::post('/messages', [MessageController::class, 'send'])->name('messages.send');
});
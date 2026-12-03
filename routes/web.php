<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReelController;
use Illuminate\Support\Facades\Route;

// Guest Routes (Login, Register, Verifikasi OTP)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('otp.verify');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.check');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('otp.resend');
});

// Authenticated Mahasiswa UNPAM Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Home, Explore, Posts & Notifications
    Route::get('/', [FeedController::class, 'index'])->name('home');
    Route::get('/explore', [FeedController::class, 'explore'])->name('explore');
    Route::post('/posts', [FeedController::class, 'storePost'])->name('posts.store');
    Route::get('/posts/{post}', [FeedController::class, 'showPost'])->whereNumber('post')->name('posts.show');
    Route::post('/posts/{post}/like', [FeedController::class, 'toggleLike'])->whereNumber('post')->name('posts.like');
    Route::post('/posts/{post}/comments', [FeedController::class, 'storeComment'])->whereNumber('post')->name('posts.comment');
    Route::post('/notifications/read', [FeedController::class, 'markNotificationsRead'])->name('notifications.read');

    // Profile & Follow
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/u/{username}', [ProfileController::class, 'show'])->name('profile.user');
    Route::get('/users/{user}/connections', [ProfileController::class, 'connections'])->whereNumber('user')->name('users.connections');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/follow/{user}', [ProfileController::class, 'toggleFollow'])->whereNumber('user')->name('users.follow');

    // Reels (Upload & Like menggunakan posts.store dan posts.like)
    Route::get('/reels', [ReelController::class, 'index'])->name('reels');

    // Direct Messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages');
    Route::get('/messages/popup/contacts', [MessageController::class, 'popupContacts'])->name('messages.popup.contacts');
    Route::get('/messages/popup/{user:username}', [MessageController::class, 'popupThread'])->name('messages.popup.thread');
    Route::post('/messages/popup/{user:username}', [MessageController::class, 'popupSend'])->name('messages.popup.send');
    Route::post('/messages/{user}', [MessageController::class, 'send'])->whereNumber('user')->name('messages.send');
    Route::post('/messages/share/{post}', [MessageController::class, 'sharePost'])->whereNumber('post')->name('messages.share');

    // SNAPGRAM / STORIES (24 JAM)
    Route::post('/stories', [FeedController::class, 'storeStory'])->name('stories.store');
    Route::post('/stories/{story}/view', [FeedController::class, 'viewStory'])->name('stories.view');
    Route::post('/stories/{story}/like', [FeedController::class, 'toggleStoryLike'])->name('stories.like');
    Route::post('/stories/{story}/reply', [FeedController::class, 'replyStory'])->name('stories.reply');
    Route::post('/stories/{story}/share', [FeedController::class, 'shareStory'])->name('stories.share');
    Route::delete('/stories/{story}', [FeedController::class, 'destroyStory'])->name('stories.destroy');
    Route::post('/posts', [FeedController::class, 'storePost'])->name('posts.store');
    Route::delete('/posts/{post}', [FeedController::class, 'destroyPost'])->whereNumber('post')->name('posts.destroy');
    
});
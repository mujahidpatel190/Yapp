<?php

use App\Http\Controllers\Auth\AuthPageController;
use App\Http\Controllers\Chat\ChatPageController;
use App\Http\Controllers\Profile\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('chat.index');
});

Route::get('/login', [AuthPageController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthPageController::class, 'showRegister'])->name('register');
Route::get('/verify-email', [AuthPageController::class, 'showVerifyNotice'])->name('verify.notice');

Route::get('/onboarding', [ProfileController::class, 'showOnboarding'])->name('profile.onboarding');
Route::get('/chat', [ChatPageController::class, 'index'])->name('chat.index');
 
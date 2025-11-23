<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Campaigns\FollowController;

// Home
use App\Http\Controllers\Campaigns\CampaignController;
use App\Http\Controllers\Contributions\ContributionController;

Route::get('/', [CampaignController::class, 'index'])->name('home');

// Campaign Managing
Route::middleware('auth')->group(function () {
    Route::get('/campaigns/create', [CampaignController::class, 'create'])->name('campaigns.create');
    Route::post('/campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
    Route::get('/campaigns/{campaign}/edit', [CampaignController::class, 'edit'])->name('campaigns.edit');
    Route::put('/campaigns/{campaign}', [CampaignController::class, 'update'])->name('campaigns.update');
    Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
    Route::post('/campaigns/{campaign}/updates', [CampaignController::class, 'createUpdate'])
        ->name('campaigns.updates.store');
    Route::get('/campaigns/{campaign}/contribute', [ContributionController::class, 'create'])
        ->name('contributions.create');

    Route::post('/campaigns/{campaign}/contribute', [ContributionController::class, 'store'])
        ->name('contributions.store');
});

Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])->name('campaigns.show');

// Authentication
Route::middleware('guest')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'authenticate');
    });

    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'showRegistrationForm')->name('register');
        Route::post('/register', 'register');
    });
});

Route::controller(LogoutController::class)->group(function () {
    Route::get('/logout', 'logout')->name('logout');
});

//Profile
Route::middleware('auth')->group(function () {
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'show')->name('profile.show');
        Route::get('/profile/edit', 'edit')->name('profile.edit');
        Route::post('/profile/edit', 'update')->name('profile.update');
    });
});

//Follow
Route::middleware('auth')->group(function () {
    Route::post('/campaigns/{campaign}/follow', [FollowController::class, 'follow'])->name('campaigns.follow');
    Route::delete('/campaigns/{campaign}/unfollow', [FollowController::class, 'unfollow'])->name('campaigns.unfollow');
});

//Notifications
Route::middleware('auth')->group(function () {
    Route::get('/api/notifications', [App\Http\Controllers\Notifications\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/api/notifications/{id}/read', [App\Http\Controllers\Notifications\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/api/notifications/read-all', [App\Http\Controllers\Notifications\NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
});

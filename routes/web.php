<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\MinistryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SermonController;
use App\Http\Controllers\DevotionalController;
use App\Http\Controllers\GiveController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SermonController as AdminSermonController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\MinistryController as AdminMinistryController;
use App\Http\Controllers\Admin\DevotionalController as AdminDevotionalController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\LeaderController;
use App\Http\Controllers\Admin\GivingController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\PrayerRequestController as AdminPrayerRequestController;
use App\Http\Controllers\PrayerRequestController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/ministries', [MinistryController::class, 'index'])->name('ministries');
Route::get('/ministries/{id}', [MinistryController::class, 'show'])->name('ministry.show');

Route::get('/events', [EventController::class, 'index'])->name('events');
Route::get('/events/{id}', [EventController::class, 'show'])->name('event.show');

Route::get('/sermons', [SermonController::class, 'index'])->name('sermons');
Route::get('/sermons/{id}', [SermonController::class, 'show'])->name('sermon.show');

Route::get('/devotionals', [DevotionalController::class, 'index'])->name('devotionals');
Route::get('/devotionals/today', [DevotionalController::class, 'today'])->name('devotional.today');
Route::get('/devotionals/{id}', [DevotionalController::class, 'show'])->name('devotional.show');

Route::get('/give', [GiveController::class, 'index'])->name('give');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/location', [LocationController::class, 'index'])->name('location');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/gallery/{id}', [GalleryController::class, 'show'])->name('gallery.show');

// Display prayer requests and submission form
Route::get('/prayer-requests', [PrayerRequestController::class, 'index'])->name('prayer-requests');
// Handle form submission
Route::post('/prayer-requests', [PrayerRequestController::class, 'store'])->name('prayer.store');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Authentication
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Protected Routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Sermons
        Route::resource('sermons', AdminSermonController::class);
        
        // Events
        Route::resource('events', AdminEventController::class);
        
        // Ministries
        Route::resource('ministries', AdminMinistryController::class);
        
        // Devotionals
        Route::resource('devotionals', AdminDevotionalController::class);
        
        // Leaders
        Route::resource('leaders', LeaderController::class);
        
        // Giving
        Route::resource('giving', GivingController::class);
        
        // Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        
        // Contact Messages
        Route::get('/messages', [AdminContactController::class, 'index'])->name('messages');
        Route::get('/messages/{id}', [AdminContactController::class, 'show'])->name('messages.show');
        Route::delete('/messages/{id}', [AdminContactController::class, 'destroy'])->name('messages.destroy');
        
        // Prayer Requests
        Route::get('/prayer-requests', [AdminPrayerRequestController::class, 'index'])->name('prayer-requests');
        Route::post('/prayer-requests/{id}/approve', [AdminPrayerRequestController::class, 'approve'])->name('prayer-requests.approve');
        Route::delete('/prayer-requests/{id}', [AdminPrayerRequestController::class, 'destroy'])->name('prayer-requests.destroy');
    });
});

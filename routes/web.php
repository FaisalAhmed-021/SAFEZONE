<?php

use App\Http\Controllers\AdminAnnouncementController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminComplaintController;
use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\BloodController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\FriendshipController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupPostController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileDetailsController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\RideRequestController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/details', [ProfileDetailsController::class, 'update'])->name('profile.details.update');

    // Groups
    Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
    Route::get('/groups/create', [GroupController::class, 'create'])->name('groups.create');
    Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/{group}', [GroupController::class, 'show'])->name('groups.show');
    Route::delete('/groups/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');
    Route::post('/groups/{group}/join', [GroupController::class, 'join'])->name('groups.join');
    Route::delete('/groups/{group}/leave', [GroupController::class, 'leave'])->name('groups.leave');
    Route::post('/groups/{group}/posts', [GroupPostController::class, 'store'])->name('groups.posts.store');
    Route::delete('/groups/{group}/posts/{groupPost}', [GroupPostController::class, 'destroy'])->name('groups.posts.destroy');

    // People and friend requests
    Route::get('/people', [FriendshipController::class, 'index'])->name('people.index');
    Route::post('/friends/{user}', [FriendshipController::class, 'store'])->name('friends.store');
    Route::patch('/friendships/{friendship}/accept', [FriendshipController::class, 'accept'])->name('friendships.accept');
    Route::delete('/friendships/{friendship}', [FriendshipController::class, 'destroy'])->name('friendships.destroy');

    // Messages (friends only)
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/image/{message}', [MessageController::class, 'image'])->name('messages.image');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{user}', [MessageController::class, 'store'])->name('messages.store');

    // Ride sharing
    Route::resource('rides', RideController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::post('/rides/{ride}/requests', [RideRequestController::class, 'store'])->name('rides.requests.store');
    Route::patch('/ride-requests/{rideRequest}', [RideRequestController::class, 'update'])->name('ride-requests.update');
    Route::delete('/ride-requests/{rideRequest}', [RideRequestController::class, 'destroy'])->name('ride-requests.destroy');

    // Job board
    Route::resource('jobs', JobListingController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->parameters(['jobs' => 'job']);

    // Buy & Sell
    Route::resource('market', ListingController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->parameters(['market' => 'listing']);
    Route::patch('/market/{listing}/close', [ListingController::class, 'close'])->name('market.close');

    // Blood donors
    Route::get('/blood', [BloodController::class, 'index'])->name('blood.index');
    Route::post('/blood', [BloodController::class, 'store'])->name('blood.store');
    Route::post('/blood/donor', [BloodController::class, 'toggleDonor'])->name('blood.donor');
    Route::patch('/blood/{bloodRequest}/fulfill', [BloodController::class, 'fulfill'])->name('blood.fulfill');
    Route::delete('/blood/{bloodRequest}', [BloodController::class, 'destroy'])->name('blood.destroy');

    // Emergency contacts (everyone can read; admins manage)
    Route::get('/emergency', [EmergencyContactController::class, 'index'])->name('emergency.index');
    Route::post('/emergency', [EmergencyContactController::class, 'store'])->name('emergency.store');
    Route::get('/emergency/{emergencyContact}/edit', [EmergencyContactController::class, 'edit'])->name('emergency.edit');
    Route::patch('/emergency/{emergencyContact}', [EmergencyContactController::class, 'update'])->name('emergency.update');
    Route::delete('/emergency/{emergencyContact}', [EmergencyContactController::class, 'destroy'])->name('emergency.destroy');

    // Uploaded images (logged-in users only)
    Route::get('/media/{path}', [MediaController::class, 'show'])->where('path', '.*')->name('media.show');

    // Complaints (members send them to the admin and follow the status)
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
});

// Admin panel
Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

Route::middleware([EnsureAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/announcements/create', [AdminAnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AdminAnnouncementController::class, 'store'])->name('announcements.store');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/content/{type}', [AdminContentController::class, 'index'])->name('content.index');
    Route::delete('/content/{type}/{id}', [AdminContentController::class, 'destroy'])->name('content.destroy');

    Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::patch('/complaints/{complaint}', [AdminComplaintController::class, 'update'])->name('complaints.update');
});

require __DIR__.'/auth.php';

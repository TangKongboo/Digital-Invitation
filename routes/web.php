<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Dashboard\InvitationController;
use App\Http\Controllers\Dashboard\GalleryController;
use App\Http\Controllers\Dashboard\AnalyticsController;
use App\Http\Controllers\Dashboard\RSVPDashboardController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\WeddingController;
use App\Http\Controllers\RSVPController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return view('welcome');
});
Route::middleware('auth')->group(function () {

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Authenticated Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('dashboard')->group(function () {

    /*
    --------------------------------------------------------------------------
    | Dashboard Home
    --------------------------------------------------------------------------
    */

    Route::get(
        '/',
        [DashboardController::class, 'index']
    )->name('dashboard');
    /*|--------------------------------------------------------------------------
    | Analytics
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/analytics',
        [AnalyticsController::class, 'index']
    )->name('analytics');


    /*
    --------------------------------------------------------------------------
    | Invitation CRUD
    --------------------------------------------------------------------------
    */

    Route::resource(
        'invitations',
        InvitationController::class
    );

    /*
    --------------------------------------------------------------------------
    | Gallery Management
    --------------------------------------------------------------------------
    */

    Route::get(
        '/gallery/{id}',
        [GalleryController::class, 'index']
    )->name('gallery.index');

    Route::post(
        '/gallery/{id}',
        [GalleryController::class, 'store']
    )->name('gallery.store');

    Route::delete(
        '/gallery/delete/{id}',
        [GalleryController::class, 'destroy']
    )->name('gallery.destroy');

    /*
    --------------------------------------------------------------------------
    | RSVP Dashboard
    --------------------------------------------------------------------------
    */

    Route::get(
        '/rsvps/{id}',
        [RSVPDashboardController::class, 'index']
    )->name('dashboard.rsvps');
});

/*
|--------------------------------------------------------------------------
| Public Wedding Invitation
|--------------------------------------------------------------------------
*/

Route::get(
    '/invitation/{slug}',
    [WeddingController::class, 'show']
)->name('invitations.show');

/*
|--------------------------------------------------------------------------
| RSVP Submit
|--------------------------------------------------------------------------
*/

Route::post(
    '/rsvp/{id}',
    [RSVPController::class, 'store']
)->name('rsvp.store');

/*
|--------------------------------------------------------------------------
| Guest Wishes
|--------------------------------------------------------------------------
*/

Route::post(
    '/wishes/{id}',
    [RSVPController::class, 'storeWish']
)->name('wish.store');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/


require __DIR__ . '/auth.php';

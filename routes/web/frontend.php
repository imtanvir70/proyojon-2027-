<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\BloodController;
use App\Http\Controllers\Frontend\TrafficAlertController;
use App\Http\Controllers\Frontend\MissingAlertController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\ProfileController;

// 1. PUBLIC GENERAL & DIRECTORY ACCESS
Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/map', 'map')->name('map');
});

Route::get('/services/{type}', [ServiceController::class, 'index'])->name('services');

// 2. PUBLIC READ-ONLY ACCESS (Traffic, Missing Radar, Blood Hub)
Route::get('/traffic', [TrafficAlertController::class, 'index'])->name('traffic.index');
Route::get('/missing', [MissingAlertController::class, 'index'])->name('missing.index');
Route::get('/missing/{id}', [MissingAlertController::class, 'show'])->whereNumber('id')->name('missing.show');
Route::get('/blood', [BloodController::class, 'index'])->name('blood.index');
Route::get('/blood/donors', [BloodController::class, 'donors'])->name('blood.donors');
Route::get('/blood/requests', [BloodController::class, 'requests'])->name('blood.requests');

// 3. USER AUTHENTICATION (PUBLIC GUEST ACCESS)
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/login/manual', 'manualLogin')->name('login.manual');
    Route::post('/register/manual', 'manualRegister')->name('register.manual');
    Route::post('/login/google/callback', 'googleCallback')->name('login.google.callback');
    Route::post('/logout', 'logout')->name('logout');
});

// 4. SENSITIVE WRITE ACTIONS & ACCOUNT STATE (STRICT AUTH REQUIRED)
Route::middleware('auth')->group(function () {
    // Traffic Reporting & Moderation
    Route::get('/traffic/create', [TrafficAlertController::class, 'create'])->name('traffic.create');
    Route::post('/traffic', [TrafficAlertController::class, 'store'])->name('traffic.store');
    Route::post('/traffic/store', [TrafficAlertController::class, 'store']);
    Route::post('/traffic/{id}/upvote', [TrafficAlertController::class, 'upvote'])->name('traffic.upvote');
    Route::post('/traffic/{id}/clear', [TrafficAlertController::class, 'clear'])->name('traffic.clear');

    // Missing Radar Reporting & Sightings
    Route::get('/missing/create', [MissingAlertController::class, 'create'])->name('missing.create');
    Route::post('/missing', [MissingAlertController::class, 'store'])->name('missing.store');
    Route::post('/missing/store', [MissingAlertController::class, 'store']);
    Route::post('/missing/{id}/sighting', [MissingAlertController::class, 'storeSighting'])->name('missing.sighting');
    Route::post('/missing/{id}/resolve', [MissingAlertController::class, 'resolve'])->name('missing.resolve');

    // Blood Request & Donor Creation
    Route::get('/blood/request/create', [BloodController::class, 'createRequest'])->name('blood.request.create');
    Route::post('/blood/request', [BloodController::class, 'storeRequest'])->name('blood.request.store');
    Route::post('/blood/request/store', [BloodController::class, 'storeRequest']);
    Route::post('/blood/donor/store', [BloodController::class, 'storeDonor'])->name('blood.donor.store');

    // User Profile Management
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

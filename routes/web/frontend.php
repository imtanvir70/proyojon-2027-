<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\BloodController;
use App\Http\Controllers\Frontend\TrafficAlertController;
use App\Http\Controllers\Frontend\MissingAlertController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\FamilyCircleController;
use App\Http\Controllers\Frontend\SitemapController;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/map', 'map')->name('map');
    Route::get('/nearby-services', 'nearbyServices')->name('nearby.services');
});

Route::view('/privacy-policy', 'frontend.privacy')->name('privacy.policy');
Route::redirect('/privacy', '/privacy-policy', 301);
Route::view('/terms', 'frontend.terms')->name('terms');
Route::redirect('/terms-and-conditions', '/terms', 301);
Route::view('/delete-account', 'frontend.delete_account')->name('delete.account');

Route::get('/services/{type?}', [ServiceController::class, 'index'])->name('services');

Route::get('/traffic', [TrafficAlertController::class, 'index'])->name('traffic.index');
Route::get('/missing', [MissingAlertController::class, 'index'])->name('missing.index');
Route::get('/missing/{id}', [MissingAlertController::class, 'show'])->whereNumber('id')->name('missing.show');
Route::get('/blood', [BloodController::class, 'index'])->name('blood.index');
Route::get('/blood/donors', [BloodController::class, 'donors'])->name('blood.donors');
Route::get('/blood/requests', [BloodController::class, 'requests'])->name('blood.requests');
Route::post('/blood/donor/{id}/contact', [BloodController::class, 'contactDonor'])->name('blood.donor.contact');

Route::get('/family/join/{code}', [FamilyCircleController::class, 'joinByLink'])->name('family.join');

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::get('/register', function() { return redirect()->route('login'); })->name('register');
    Route::post('/login/manual', 'manualLogin')->name('login.manual');
    Route::post('/register/manual', 'manualRegister')->name('register.manual');
    Route::post('/login/google/callback', 'googleCallback')->name('login.google.callback');
    Route::post('/logout', 'logout')->name('logout');
});

Route::get('/dashboard', function() { return redirect()->route('profile'); })->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/traffic/create', [TrafficAlertController::class, 'create'])->name('traffic.create');
    Route::post('/traffic', [TrafficAlertController::class, 'store'])->name('traffic.store');
    Route::post('/traffic/store', [TrafficAlertController::class, 'store']);
    Route::post('/traffic/{id}/upvote', [TrafficAlertController::class, 'upvote'])->name('traffic.upvote');
    Route::post('/traffic/{id}/clear', [TrafficAlertController::class, 'clear'])->name('traffic.clear');

    Route::get('/missing/create', [MissingAlertController::class, 'create'])->name('missing.create');
    Route::post('/missing', [MissingAlertController::class, 'store'])->name('missing.store');
    Route::post('/missing/store', [MissingAlertController::class, 'store']);
    Route::post('/missing/{id}/sighting', [MissingAlertController::class, 'storeSighting'])->name('missing.sighting');
    Route::post('/missing/{id}/resolve', [MissingAlertController::class, 'resolve'])->name('missing.resolve');

    Route::get('/blood/donor-profile', [BloodController::class, 'donorProfile'])->name('blood.donor.profile');
    Route::post('/blood/donor-profile', [BloodController::class, 'saveDonorProfile'])->name('blood.donor.profile.save');
    Route::delete('/blood/donor-profile', [BloodController::class, 'deleteDonorProfile'])->name('blood.donor.profile.delete');
    Route::get('/blood/request/create', [BloodController::class, 'createRequest'])->name('blood.request.create');
    Route::post('/blood/request', [BloodController::class, 'storeRequest'])->name('blood.request.store');
    Route::post('/blood/request/store', [BloodController::class, 'storeRequest']);
    Route::post('/blood/donor/store', [BloodController::class, 'storeDonor'])->name('blood.donor.store');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::post('/profile/donor-availability', [ProfileController::class, 'toggleDonorAvailability'])->name('profile.donor.toggle');
    Route::delete('/profile/delete', [ProfileController::class, 'destroy'])->name('profile.delete');
    Route::post('/fcm-token', [ProfileController::class, 'updateFcmToken'])->name('fcm.token.update');

    Route::post('/services/store', [ServiceController::class, 'store'])->name('services.store');

    Route::get('/family/members', [FamilyCircleController::class, 'index'])->name('family.members');
    Route::post('/family/invite', [FamilyCircleController::class, 'generateInvite'])->name('family.invite');
    Route::post('/family/accept', [FamilyCircleController::class, 'acceptInvite'])->name('family.accept');
    Route::delete('/family/members/{id}', [FamilyCircleController::class, 'removeMember'])->name('family.remove');
});

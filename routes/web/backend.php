<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AuthCheck;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\LoginCheck;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\BloodDonorController;
use App\Http\Controllers\Backend\EmergencyServiceController;
use App\Http\Controllers\Backend\ServiceCategoryController;
use App\Http\Controllers\Backend\HotlineController;

Route::middleware([LoginCheck::class])->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/admin', 'loginView')->name('admin.root');
        Route::get('/admin/login', 'loginView')->name('admin.login');
        Route::post('/login-process', 'loginProcess')->name('loginProcess');
        Route::post('/admin/login-process', 'loginProcess');
        
        Route::get('/admin/register', 'registerView')->name('register');
        Route::post('/register-process', 'registerProcess')->name('registerProcess');
        Route::post('/admin/register-process', 'registerProcess');
    });
});

Route::middleware([AuthCheck::class, CheckPermission::class])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::controller(AuthController::class)->group(function () {
        Route::get('/logout', 'logout')->name('logout');
    });
    
    // Role & Admin (User) Management
    Route::controller(RoleController::class)->group(function () {
        Route::get('/roles', 'index')->name('roles.index');
        Route::post('/roles/store', 'store')->name('roles.store');
        Route::get('/roles/permissions/{id}', 'getPermissions')->name('roles.permissions.get');
        Route::post('/roles/permissions/update', 'updatePermissions')->name('roles.permissions.update');
        Route::post('/roles/sync-routes', 'syncRoutes')->name('roles.sync');
        Route::post('/roles/update', 'updateRole')->name('roles.update');
        Route::post('/roles/delete', 'deleteRole')->name('roles.delete');

        Route::post('/users/store', 'storeUser')->name('users.store');
        Route::get('/users/permissions/{id}', 'getUserPermissions')->name('users.permissions.get');
        Route::post('/users/permissions/update', 'updateUserPermissions')->name('users.permissions.update');

        Route::get('/users/edit/{id}', 'editUser')->name('users.edit');
        Route::post('/users/update', 'updateUser')->name('users.update');
        Route::post('/users/delete', 'deleteUser')->name('users.delete');
    });

    Route::prefix('admin')->controller(BloodDonorController::class)->group(function () {
        Route::get('/blood-donors', 'index');
        Route::post('/blood-donors/store', 'store');
        Route::get('/blood-donors/{id}/edit', 'edit');
        Route::post('/blood-donors/{id}/update', 'update');
        Route::delete('/blood-donors/{id}/delete', 'destroy');
    });

    // Emergency Services (Police, Ambulance, Fire Service, Hospital, etc.)


    Route::prefix('admin')->controller(EmergencyServiceController::class)->group(function () {
        Route::get('/service/{type}', 'index')->name('emergency.index');
        Route::post('/service/{type}/store', 'store')->name('emergency.store');
        Route::get('/service/edit/{id}', 'edit')->name('emergency.edit');
        Route::post('/service/update/{id}', 'update')->name('emergency.update');
        Route::post('/service/approve/{id}', 'approve')->name('emergency.approve');
        Route::delete('/service/delete/{id}', 'destroy')->name('emergency.delete');
    });

    // Homepage Service Categories
    Route::prefix('admin/service-categories')->controller(ServiceCategoryController::class)->group(function () {
        Route::get('/', 'index')->name('admin.service_categories.index');
        Route::post('/store', 'store')->name('admin.service_categories.store');
        Route::get('/edit/{id}', 'edit')->name('admin.service_categories.edit');
        Route::post('/update/{id}', 'update')->name('admin.service_categories.update');
        Route::post('/toggle-status/{id}', 'toggleStatus')->name('admin.service_categories.toggle_status');
        Route::delete('/delete/{id}', 'destroy')->name('admin.service_categories.delete');
    });

    // Homepage Emergency Hotlines
    Route::prefix('admin/hotlines')->controller(HotlineController::class)->group(function () {
        Route::get('/', 'index')->name('admin.hotlines.index');
        Route::post('/store', 'store')->name('admin.hotlines.store');
        Route::get('/edit/{id}', 'edit')->name('admin.hotlines.edit');
        Route::post('/update/{id}', 'update')->name('admin.hotlines.update');
        Route::post('/toggle-status/{id}', 'toggleStatus')->name('admin.hotlines.toggle_status');
        Route::delete('/delete/{id}', 'destroy')->name('admin.hotlines.delete');
    });

});
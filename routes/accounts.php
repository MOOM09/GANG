<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\SuperAdminAuthController;
use App\Http\Controllers\Auth\AdminRegisteredController;
use App\Http\Controllers\Auth\AdminAuthController;

use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\AdminController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\CourtsController;
use App\Http\Controllers\SuperAdmin\SportsController;
use App\Http\Controllers\SuperAdmin\OwnerApplicationController as SuperOwnerApplicationController;
use App\Http\Controllers\SuperAdmin\ProfileController as SuperAdminProfileController;
use App\Http\Controllers\SuperAdmin\GangSiteManagementController;

use App\Http\Controllers\Admin\OwnerApplicationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MyCourtsController;
use App\Http\Controllers\Admin\ReservationsController;
use App\Http\Controllers\Admin\GangSiteStudioController;
use App\Http\Controllers\Admin\MyProfileController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\GroupGameController;
use App\Http\Controllers\Admin\SmsLogController;

// =========================
// Super Admin Routes
// =========================

Route::prefix('super-admin')->name('super_admin.')->group(function () {

    Route::middleware('guest:super_admin')->group(function () {

        Route::get('/login', [SuperAdminAuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [SuperAdminAuthController::class, 'login'])
            ->name('login.submit');
    });

    Route::middleware('auth:super_admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Super Admin Profile
        Route::get('/profile', [SuperAdminProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::patch('/profile', [SuperAdminProfileController::class, 'update'])
            ->name('profile.update');

        Route::put('/profile/password', [SuperAdminProfileController::class, 'updatePassword'])
            ->name('profile.password');

        // Admins
        Route::get('/admins', [AdminController::class, 'index'])
            ->name('admins.index');

        Route::get('/admins/{admin}', [AdminController::class, 'show'])
            ->name('admins.show');

        Route::patch('/admins/{admin}/status', [AdminController::class, 'updateStatus'])
            ->name('admins.status');

        // Users
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])
            ->name('users.status');

        // Sports
        Route::get('/sports', [SportsController::class, 'index'])
            ->name('sports.index');

        Route::post('/sports', [SportsController::class, 'store'])
            ->name('sports.store');

        Route::put('/sports/{sport}', [SportsController::class, 'update'])
            ->name('sports.update');

        Route::delete('/sports/{sport}', [SportsController::class, 'destroy'])
            ->name('sports.destroy');

        // Courts
        Route::get('/courts', [CourtsController::class, 'index'])
            ->name('courts.index');

        Route::get('/courts/{court}', [CourtsController::class, 'show'])
            ->name('courts.show');

        Route::get('/courts/{court}/photo', [CourtsController::class, 'photo'])
            ->name('courts.photo');

        Route::patch('/courts/{court}/status', [CourtsController::class, 'updateStatus'])
            ->name('courts.status');

        // Owner Applications
        Route::get('/applications', [SuperOwnerApplicationController::class, 'index'])
            ->name('applications.index');

        Route::get('/applications/{application}', [SuperOwnerApplicationController::class, 'show'])
            ->name('applications.show');

        Route::patch('/applications/{application}/approve', [SuperOwnerApplicationController::class, 'approve'])
            ->name('applications.approve');

        Route::patch('/applications/{application}/reject', [SuperOwnerApplicationController::class, 'reject'])
            ->name('applications.reject');

        Route::get('/applications/{application}/attachments/{attachment}', [SuperOwnerApplicationController::class, 'download'])
            ->name('applications.attachments.download');

        // Gang Site Studio
        Route::get('/site-studio/requests', [\App\Http\Controllers\SuperAdmin\WebsiteRequestController::class, 'index'])->name('site-studio.requests');
        Route::patch('/site-studio/requests/{featureRequest}', [\App\Http\Controllers\SuperAdmin\WebsiteRequestController::class, 'update'])->name('site-studio.requests.update');

        Route::get('/site-studio', [GangSiteManagementController::class, 'index'])
            ->name('site-studio.index');

        Route::patch('/site-studio/{website}/toggle', [GangSiteManagementController::class, 'toggle'])
            ->name('site-studio.toggle');

        Route::patch('/site-studio/{website}/renew', [GangSiteManagementController::class, 'renew'])
            ->name('site-studio.renew');

        // Logout
        Route::post('/logout', [SuperAdminAuthController::class, 'logout'])
            ->name('logout');
    });
});

// =========================
// Court Owner (Admin) Routes
// =========================

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest:admin')->group(function () {

        Route::get('/register', [AdminRegisteredController::class, 'create'])
            ->name('register');

        Route::post('/register', [AdminRegisteredController::class, 'store'])
            ->name('register.store');

        Route::get('/login', [AdminAuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AdminAuthController::class, 'login'])
            ->name('login.submit');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/verify-email', [\App\Http\Controllers\Auth\OwnerEmailVerificationController::class, 'notice'])->name('verification.notice');
        Route::post('/verify-email', [\App\Http\Controllers\Auth\OwnerEmailVerificationController::class, 'verify'])->middleware('throttle:10,1')->name('verification.verify');
        Route::get('/verify-phone', [\App\Http\Controllers\Auth\OwnerEmailVerificationController::class, 'phone'])->name('verification.phone');
        Route::post('/verify-phone', [\App\Http\Controllers\Auth\OwnerEmailVerificationController::class, 'verifyPhone'])->middleware('throttle:10,1')->name('verification.phone.confirm');
        Route::post('/verify-phone/send', [\App\Http\Controllers\Auth\OwnerEmailVerificationController::class, 'sendPhone'])->middleware('throttle:6,1')->name('verification.phone.send');
        Route::post('/email/verification-notification', [\App\Http\Controllers\Auth\OwnerEmailVerificationController::class, 'send'])->middleware('throttle:6,1')->name('verification.send');

        // Available to all logged-in owners
        Route::get('/pending', [OwnerApplicationController::class, 'index'])
            ->name('pending');

        Route::view('/terms', 'admins.owner-terms')->name('terms');

        Route::post('/application', [OwnerApplicationController::class, 'store'])
            ->name('application.store');

        Route::patch('/application/{application}', [OwnerApplicationController::class, 'update'])
            ->whereNumber('application')
            ->name('application.update');

        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');

        // Active owners only
        Route::middleware('admin.active')->group(function () {

            // Dashboard
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            // My Courts
            Route::get('/courts', [MyCourtsController::class, 'index'])
                ->name('courts.index');

            Route::get('/courts/create', [MyCourtsController::class, 'create'])
                ->name('courts.create');

            Route::post('/courts/store', [MyCourtsController::class, 'store'])
                ->name('courts.store');

            Route::get('/courts/{id}', [MyCourtsController::class, 'show'])
                ->whereNumber('id')
                ->name('courts.show');

            Route::get('/courts/{id}/photo', [MyCourtsController::class, 'photo'])
                ->whereNumber('id')
                ->name('courts.photo');

            Route::get('/courts/{id}/edit', [MyCourtsController::class, 'edit'])
                ->name('courts.edit');

            Route::put('/courts/{id}', [MyCourtsController::class, 'update'])
                ->name('courts.update');

            Route::delete('/courts/{id}', [MyCourtsController::class, 'destroy'])
                ->name('courts.destroy');

            // Reservations
            Route::get('/reservations', [ReservationsController::class, 'index'])
                ->name('reservations.index');

            Route::patch('/reservations/{id}/confirm', [ReservationsController::class, 'confirm'])
                ->name('reservations.confirm');

            Route::patch('/reservations/{id}/cancel', [ReservationsController::class, 'cancel'])
                ->name('reservations.cancel');

            Route::patch('/reservations/{id}/complete', [ReservationsController::class, 'complete'])
                ->name('reservations.complete');

            // Admin Profile
            Route::get('/profile', [MyProfileController::class, 'index'])
                ->name('profile.index');

            Route::put('/profile', [MyProfileController::class, 'update'])
                ->name('profile.update');

            // Subscriptions Management
            Route::get('/subscriptions/players', [SubscriptionController::class, 'players'])
                ->name('subscriptions.players');
            Route::resource('subscriptions', SubscriptionController::class)->except(['destroy']);

            // Preserve Tarifi subscription URL
            Route::get('/subscription', [SubscriptionController::class, 'index'])
                ->name('subscription.index');

            // Group Games Management
            Route::resource('group-games', GroupGameController::class)
                ->except(['show', 'create']);

            Route::patch('/group-games/{id}/cancel', [GroupGameController::class, 'cancel'])
                ->name('group-games.cancel');

            Route::patch('/group-games/{id}/complete', [GroupGameController::class, 'complete'])
                ->name('group-games.complete');

            Route::get('/sms-logs', [SmsLogController::class, 'index'])
                ->name('sms-logs.index');

            // AI design workspace (all writes scoped to the authenticated owner).
            Route::prefix('site-studio/designer')->name('site-studio.designer.')->controller(\App\Http\Controllers\Admin\WebsiteDesignController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/prompt', 'prompt')->middleware('throttle:3,1')->name('prompt');
                Route::post('/features', 'features')->name('features');
                Route::post('/pages', 'savePage')->name('pages.save');
                Route::delete('/pages/{page}', 'deletePage')->whereNumber('page')->name('pages.delete');
                Route::post('/versions/{version}/restore', 'restore')->whereNumber('version')->name('restore');
                Route::post('/requests', 'requestFeature')->middleware('throttle:10,1')->name('request');
            });

            Route::prefix('site-studio/business')->name('site-studio.business.')->controller(\App\Http\Controllers\Admin\WebsiteBusinessController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/offers', 'offer')->name('offers.store');
                Route::delete('/offers/{offer}', 'removeOffer')->whereNumber('offer')->name('offers.destroy');
                Route::post('/tournaments', 'tournament')->name('tournaments.store');
                Route::patch('/tournaments/{tournament}', 'cancelTournament')->whereNumber('tournament')->name('tournaments.cancel');
                Route::get('/tournaments/{tournament}/players', 'entrants')->whereNumber('tournament')->name('tournaments.players');
                Route::post('/notifications', 'notifyCustomer')->middleware('throttle:10,1')->name('notifications.store');
            });

            // Gang Site Studio
            Route::get('/site-studio', [GangSiteStudioController::class, 'index'])
                ->name('site-studio.index');

            Route::get('/site-studio/settings', [GangSiteStudioController::class, 'settings'])->name('site-studio.settings');

            Route::post('/site-studio', [GangSiteStudioController::class, 'store'])
                ->name('site-studio.store');

            Route::put('/site-studio', [GangSiteStudioController::class, 'update'])
                ->name('site-studio.update');

            Route::patch('/site-studio/sections/{section}', [GangSiteStudioController::class, 'updateSection'])
                ->name('site-studio.section');

            Route::delete('/site-studio/sections/{section}/image', [GangSiteStudioController::class, 'deleteImage'])
                ->name('site-studio.image.delete');

            Route::post('/site-studio/generate', [GangSiteStudioController::class, 'generate'])
                ->middleware('throttle:3,1')
                ->name('site-studio.generate');

            Route::get('/site-studio/preview/{page?}', [GangSiteStudioController::class, 'preview'])
                ->name('site-studio.preview');

            Route::post('/site-studio/publish', [GangSiteStudioController::class, 'publish'])
                ->name('site-studio.publish');

            Route::post('/site-studio/unpublish', [GangSiteStudioController::class, 'unpublish'])
                ->name('site-studio.unpublish');
        });
    });
});

<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SportsController;
use App\Http\Controllers\CourtsController;
use App\Http\Controllers\GroupGameController;
use App\Http\Controllers\WaitingListController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicGangSiteController;
use App\Http\Controllers\TenantTransactionController;
use App\Http\Controllers\TenantAuthController;
use App\Http\Controllers\Auth\PhoneVerificationController;

// Tenant website: shared Laravel services, isolated facility data.
Route::get('/sites/{slug}', [PublicGangSiteController::class, 'show'])->name('gang.sites.show');
Route::get('/sites/{slug}/pages/{page}', [PublicGangSiteController::class, 'page'])->name('gang.sites.page');
Route::get('/sites/{slug}/courts', [PublicGangSiteController::class, 'courts'])->name('gang.sites.courts');
Route::get('/sites/{slug}/courts/{court}', [PublicGangSiteController::class, 'court'])->whereNumber('court')->name('gang.sites.court');
Route::get('/sites/{slug}/games', [PublicGangSiteController::class, 'games'])->name('gang.sites.games');
Route::get('/sites/{slug}/games/{game}', [TenantTransactionController::class, 'gameShow'])->name('gang.sites.game');
Route::get('/sites/{slug}/subscriptions', [SubscriptionController::class, 'create'])->name('gang.sites.subscriptions');
Route::prefix('/sites/{slug}')->name('gang.sites.')->controller(TenantAuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'authenticate')->name('login.store');
    Route::get('/register', 'register')->name('register');
    Route::post('/register', 'store')->middleware('throttle:5,10')->name('register.store');
    Route::post('/logout', 'logout')->middleware('auth:web')->name('logout');
    Route::get('/google', 'google')->middleware('throttle:10,1')->name('google');
    Route::get('/forgot-password', 'forgot')->name('password.request');
    Route::post('/forgot-password', 'emailReset')->middleware('throttle:5,10')->name('password.email');
    Route::get('/reset-password/{token}', 'resetForm')->name('password.reset');
    Route::post('/reset-password', 'reset')->middleware('throttle:10,10')->name('password.store');
    Route::middleware(['auth:web', \App\Http\Middleware\EnsureTenantCustomerActive::class])->group(function () {
        Route::get('/verify-phone', 'phone')->name('phone.verify');
        Route::post('/verify-phone/send', 'send')->middleware('throttle:3,10')->name('phone.send');
        Route::post('/verify-phone', 'verify')->middleware('throttle:10,10')->name('phone.confirm');
    });
});
Route::prefix('/sites/{slug}')->name('gang.sites.')->controller(\App\Http\Controllers\WebsiteBusinessController::class)->group(function () {
    Route::get('/offers', 'offers')->name('offers');
    Route::get('/tournaments', 'tournaments')->name('tournaments');
    Route::get('/assistant', 'chatbot')->name('chatbot');
    Route::post('/assistant', 'ask')->middleware('throttle:5,1')->name('chatbot.ask');
    Route::middleware(['auth:web', \App\Http\Middleware\EnsureTenantCustomerActive::class])->group(function () {
        Route::post('/tournaments/{tournament}/join', 'join')->whereNumber('tournament')->name('tournaments.join');
        Route::delete('/tournaments/{tournament}/join', 'leave')->whereNumber('tournament')->name('tournaments.leave');
        Route::get('/notifications', 'notifications')->name('notifications');
        Route::post('/notifications/{notice}/read', 'markRead')->name('notifications.read');
    });
});
Route::middleware(['auth:web', \App\Http\Middleware\EnsureTenantCustomerActive::class])->group(function () {
    Route::post('/sites/{slug}/subscriptions', [SubscriptionController::class, 'store'])->name('gang.sites.subscriptions.store');
    Route::post('/sites/{slug}/subscriptions/check-availability', [SubscriptionController::class, 'checkAvailability'])->name('gang.sites.subscriptions.availability');
    Route::get('/sites/{slug}/favorites', [PublicGangSiteController::class, 'favorites'])->name('gang.sites.favorites');
    Route::post('/sites/{slug}/courts/{court}/favorite', [\App\Http\Controllers\WebsiteFavoriteController::class, 'update'])->whereNumber('court')->middleware('throttle:30,1')->name('gang.sites.favorites.update');
    Route::get('/sites/{slug}/my-bookings', [PublicGangSiteController::class, 'bookings'])->name('gang.sites.bookings');
    Route::get('/sites/{slug}/courts/{court}/availability', [BookingController::class, 'siteAvailability'])->whereNumber('court')->name('gang.sites.availability');
    Route::get('/sites/{slug}/book', [BookingController::class, 'create'])->name('gang.sites.book');
    Route::post('/sites/{slug}/book', [BookingController::class, 'store'])->name('gang.sites.book.store');
    Route::prefix('/sites/{slug}')->name('gang.sites.')->controller(TenantTransactionController::class)->group(function () {
        Route::get('/bookings/{booking}/payments/{stage}', 'bookingCheckout')->name('payments.checkout');
        Route::get('/bookings/{booking}/payments/{stage}/success', 'bookingSuccess')->name('payments.success');
        Route::get('/bookings/{booking}/payments/{stage}/cancel', 'bookingPaymentCancel')->name('payments.cancel');
        Route::post('/bookings/{booking}/payments/{stage}/demo', 'bookingDemo')->name('payments.demo');
        Route::post('/bookings/{booking}/cancel', 'bookingCancel')->name('bookings.cancel');
        Route::get('/my-subscriptions', 'subscriptions')->name('my-subscriptions');
        Route::get('/subscriptions/{subscription}/invoice', 'subscriptionInvoice')->name('subscriptions.invoice');
        Route::post('/subscriptions/{subscription}/stripe-checkout', 'subscriptionCheckout')->name('subscriptions.checkout');
        Route::get('/subscriptions/{subscription}/stripe-success', 'subscriptionSuccess')->name('subscriptions.success');
        Route::delete('/subscriptions/{subscription}', 'subscriptionCancel')->name('subscriptions.destroy');
        Route::post('/games/{game}/join', 'gameJoin')->name('game.join');
        Route::post('/games/{game}/leave', 'gameLeave')->name('game.leave');
        Route::post('/games/{game}/balance', 'gameBalance')->name('game.payment.balance');
        Route::get('/games/{game}/payments/{payment}', 'gameCheckout')->name('game.payment.checkout');
        Route::post('/games/{game}/payments/{payment}/confirm', 'gameConfirm')->name('game.payment.confirm');
        Route::post('/games/{game}/payments/{payment}/cancel', 'gameCancel')->name('game.payment.cancel');
    });
});

// CourtBook - Public Pages

Route::get('/', [HomeController::class, 'index'])
    ->name('courtbook.home');

Route::view('/terms-and-conditions', 'pages.terms')
    ->name('courtbook.terms');

Route::view('/courtbook/profile', 'pages.profile')->name('courtbook.profile');
Route::view('/courtbook/login', 'pages.login')->name('courtbook.login');
Route::view('/courtbook/register', 'pages.register')->name('courtbook.register');
Route::view('/courtbook/forgot-password', 'pages.forgot-password')->name('courtbook.forgot-password');

Route::view('/courts', 'pages.courts')->name('courtbook.courts');
Route::view('/courts/{court}', 'pages.court')->name('courtbook.court');
Route::view('/nearby', 'pages.nearby')->name('courtbook.nearby');

// Route::view('/games/create', 'pages.create-game')->name('courtbook.create-game');
// Route::view('/games/{game}', 'pages.game')->name('courtbook.game');

// Route::view('/waitlist', 'pages.waitlist')->name('courtbook.waitlist');



Route::get('/bookings', [BookingController::class, 'index'])->name('courtbook.bookings');
Route::get('/courts/{court}/availability', [BookingController::class, 'availability'])
    ->name('courtbook.courts.availability');
Route::middleware('auth')->group(function () {
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('courtbook.booking.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('courtbook.bookings.store');
    Route::get('/bookings/{booking}/payments/{stage}', [PaymentController::class, 'checkout'])
        ->name('courtbook.payments.checkout');
    Route::get('/bookings/{booking}/payments/{stage}/success', [PaymentController::class, 'success'])
        ->name('courtbook.payments.success');
    Route::get('/bookings/{booking}/payments/{stage}/cancel', [PaymentController::class, 'cancel'])
        ->name('courtbook.payments.cancel');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])
        ->name('courtbook.bookings.cancel');
    Route::post('/bookings/{booking}/payments/{stage}/demo', [PaymentController::class, 'completeDemo'])
        ->name('courtbook.payments.demo');
});
Route::view('/my-games', 'pages.my-games')->name('courtbook.my-games');
Route::view('/notifications', 'pages.notifications')->name('courtbook.notifications');
// Gang AI: the existing assistant page now uses database-backed Gemini results.
Route::get('/assistant', [\App\Http\Controllers\AiAssistantController::class, 'index'])
    ->name('courtbook.assistant');
Route::post('/assistant/stream', [\App\Http\Controllers\AiAssistantController::class, 'sendStream'])
    ->middleware('throttle:12,1')->name('ai.stream');
Route::post('/assistant/message', [\App\Http\Controllers\AiAssistantController::class, 'send'])
    ->middleware('throttle:12,1')->name('ai.chat');
Route::post('/assistant/new', [\App\Http\Controllers\AiAssistantController::class, 'new'])
    ->name('ai.new');
Route::middleware('auth')->group(function () {
    Route::patch('/assistant/conversations/{conversation}', [\App\Http\Controllers\AiAssistantController::class, 'rename'])
        ->name('ai.rename');
    Route::delete('/assistant/conversations/{conversation}', [\App\Http\Controllers\AiAssistantController::class, 'destroy'])
        ->name('ai.delete');
});
Route::view('/modals', 'pages.modals')->name('courtbook.modals');

// Player Profile

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Subscriptions

Route::get('/subscriptions', [SubscriptionController::class, 'create'])
    ->name('courtbook.subscriptions');

// Stripe sends signed webhooks without browser CSRF; exclude only this route in bootstrap/app.php.
Route::post('/stripe/subscriptions/webhook', [\App\Http\Controllers\SubscriptionStripeController::class, 'webhook'])
    ->name('subscriptions.stripe.webhook');

Route::middleware('auth')->group(function () {
    Route::get('/subscriptions/{subscription}/invoice', [\App\Http\Controllers\SubscriptionStripeController::class, 'invoice'])->name('subscriptions.invoice');
    Route::post('/subscriptions/{subscription}/stripe-checkout', [\App\Http\Controllers\SubscriptionStripeController::class, 'checkout'])->name('subscriptions.stripe.checkout');
    Route::get('/subscriptions/{subscription}/stripe-success', [\App\Http\Controllers\SubscriptionStripeController::class, 'success'])->name('subscriptions.stripe.success');
});

Route::middleware('auth')->group(function () {
    Route::post('/subscriptions/check-availability' , [SubscriptionController::class, 'checkAvailability'])
        ->name('subscriptions.check-availability');

    Route::get('/my-subscriptions', [SubscriptionController::class, 'index'])
        ->name('courtbook.my-subscriptions');

    Route::resource('subscriptions', SubscriptionController::class)
        ->except(['index', 'create']);
});

// Group Games


// ==========================================
// Group Games
// ==========================================

// List all games
Route::get('/games', [GroupGameController::class, 'index'])
	->name('games.index');

// Keep old links working
Route::get('/courtbook/games', [GroupGameController::class, 'index'])
	->name('courtbook.games');

// Show game
Route::get('/games/{game}', [GroupGameController::class, 'show'])
	->name('games.show');

// Compatibility with old Blade links
Route::get('/courtbook/games/{game}', [GroupGameController::class, 'show'])
	->name('courtbook.game');

// Join / Leave
Route::post('/games/{game}/join', [GroupGameController::class, 'join'])
    ->middleware('auth')->name('games.join');

Route::post('/games/{game}/leave', [GroupGameController::class, 'leave'])
    ->middleware('auth')->name('games.leave');

Route::get('/games/{game}/payments/{payment}', [GroupGameController::class, 'paymentCheckout'])
    ->middleware('auth')->name('games.payment.checkout');

Route::post('/games/{game}/balance', [GroupGameController::class, 'balancePayment'])
    ->middleware('auth')->name('games.payment.balance');

Route::post('/games/{game}/payments/{payment}/confirm', [GroupGameController::class, 'confirmPayment'])
    ->middleware('auth')->name('games.payment.confirm');

Route::post('/games/{game}/payments/{payment}/cancel', [GroupGameController::class, 'cancelPayment'])
    ->middleware('auth')->name('games.payment.cancel');


Route::get('/waitlist', [WaitingListController::class, 'index'])->name('waitlist.index');
Route::get('/waitlist/create', [WaitingListController::class, 'create'])
    ->middleware('auth')->name('waitlist.create');

Route::post('/waitlist', [WaitingListController::class, 'store'])
    ->middleware('auth')->name('waitlist.store');

Route::delete('/waitlist/{waitingList}', [WaitingListController::class, 'destroy'])
    ->middleware('auth')->name('waitlist.destroy');

Route::get('/courtbook/waitlist', [WaitingListController::class, 'index'])
    ->name('courtbook.waitlist');

Route::post('/waiting-list/{waitingList}/accept', [WaitingListController::class, 'accept'])
    ->middleware('auth')->name('waiting-list.accept');

// Reviews Management

Route::get('/reviews', [ReviewController::class, 'index'])
    ->name('reviews.index');

Route::middleware('auth')->group(function () {
    Route::resource('reviews', ReviewController::class)
        ->except(['index', 'show']);
});

Route::get('/reviews/{review}', [ReviewController::class, 'show'])
    ->whereNumber('review')
    ->name('reviews.show');

Route::middleware('auth')->group(function () {
    Route::get('/bookings/{booking}', [
        BookingController::class,
        'show',
    ])->name('bookings.show');

    Route::put('/bookings/{booking}', [
        BookingController::class,
        'update',
    ])->name('bookings.update');

Route::middleware('auth')->group(function () {
    Route::get('/verify-phone', [PhoneVerificationController::class, 'show'])
        ->name('phone.verify');

    Route::post('/verify-phone/send', [PhoneVerificationController::class, 'send'])
        ->middleware('throttle:3,10')
        ->name('phone.send');

    Route::post('/verify-phone', [PhoneVerificationController::class, 'verify'])
        ->middleware('throttle:10,10')
        ->name('phone.confirm');
});

});
require __DIR__ . '/auth.php';

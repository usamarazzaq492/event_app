<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\EventWebController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\AdsController;
use App\Http\Controllers\Web\TicketController;
use App\Http\Controllers\Web\PromotionWebController;
use App\Http\Controllers\Web\PaymentQrWebController;

// Home and static pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/styleguide', 'styleguide')->name('styleguide');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->middleware('throttle:3,10')->name('contact.submit');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/account-deletion', [HomeController::class, 'accountDeletion'])->name('account-deletion');

// Events routes
Route::get('/events', [EventWebController::class, 'index'])->name('events.index');
Route::get('/events/search', [EventWebController::class, 'search'])->name('events.search');
Route::get('/events/create', [EventWebController::class, 'create'])->name('events.create')->middleware('auth');
Route::post('/events', [EventWebController::class, 'store'])->name('events.store')->middleware('auth');
Route::get('/events/{id}', [EventWebController::class, 'show'])->name('events.show');
Route::get('/events/{id}/edit', [EventWebController::class, 'edit'])->name('events.edit')->middleware('auth');
Route::put('/events/{id}', [EventWebController::class, 'update'])->name('events.update')->middleware('auth');
Route::post('/events/{id}/book', [EventWebController::class, 'book'])->name('events.book')->middleware('auth');

// Promotion routes
Route::get('/promotion/select-event', [PromotionWebController::class, 'selectEvent'])->name('promotion.select-event')->middleware('auth');
Route::get('/events/{id}/promote', [PromotionWebController::class, 'show'])->name('promotion.show')->middleware('auth');
Route::post('/events/{id}/promote/process', [PromotionWebController::class, 'processPayment'])->name('promotion.process')->middleware('auth');

// Payment QR Code routes
Route::get('/events/{id}/payment-qr', [PaymentQrWebController::class, 'showGenerate'])->name('payment-qr.show')->middleware('auth');
Route::post('/events/{id}/payment-qr/generate', [PaymentQrWebController::class, 'generate'])->name('payment-qr.generate')->middleware('auth');
Route::post('/events/{id}/payment-qr/{qrId}/deactivate', [PaymentQrWebController::class, 'deactivate'])->name('payment-qr.deactivate')->middleware('auth');
Route::get('/pay', [PaymentQrWebController::class, 'showPayment'])->name('payment-qr.payment');

// Ads routes
Route::get('/ads', [AdsController::class, 'index'])->name('ads.index');
Route::get('/ads/create', [AdsController::class, 'create'])->name('ads.create')->middleware('auth');
Route::post('/ads', [AdsController::class, 'store'])->name('ads.store')->middleware('auth');
Route::get('/ads/{id}', [AdsController::class, 'show'])->name('ads.show');
Route::get('/ads/{id}/edit', [AdsController::class, 'edit'])->name('ads.edit')->middleware('auth');
Route::put('/ads/{id}', [AdsController::class, 'update'])->name('ads.update')->middleware('auth');
Route::delete('/ads/{id}', [AdsController::class, 'destroy'])->name('ads.destroy')->middleware('auth');
Route::post('/ads/{id}/donate', [AdsController::class, 'donate'])->name('ads.donate')->middleware('auth');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,60');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Email verification routes
Route::get('/verify-email', [AuthController::class, 'showVerifyEmail'])->name('verify.email');
Route::post('/verify-email', [AuthController::class, 'verifyEmail'])->middleware('throttle:10,1')->name('verify.email.submit');

// Password reset routes (OTP-based)
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:3,60')->name('password.email');
Route::get('/verify-otp', [AuthController::class, 'showVerifyOTP'])->name('password.verify-otp');
Route::post('/verify-otp', [AuthController::class, 'verifyPasswordOTP'])->middleware('throttle:10,1')->name('password.verify-otp.submit');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,60')->name('password.update');

// Profile routes
Route::get('/profile', [AuthController::class, 'profile'])->name('profile')->middleware('auth');
Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update')->middleware('auth');
Route::post('/profile/password', [AuthController::class, 'changePassword'])->name('profile.password')->middleware('auth');
Route::post('/profile/delete', [AuthController::class, 'deleteAccount'])->name('profile.delete')->middleware('auth');

// Ticket routes
Route::get('/ticket/{bookingId}', [TicketController::class, 'downloadTicket'])->name('ticket.download')->middleware('auth');

// PayPal Payment Routes
Route::get('/paypal-payment/{eventId}', [App\Http\Controllers\Web\PayPalPaymentController::class, 'showEventPayment'])->name('paypal.payment');
Route::post('/paypal-payment/{eventId}', [App\Http\Controllers\Web\PayPalPaymentController::class, 'processEventPayment'])->middleware('throttle:10,1')->name('paypal.payment.process');

Route::get('/paypal-donate/{transactionId}', [App\Http\Controllers\Web\PayPalPaymentController::class, 'showDonationForm'])->name('paypal.donate');
Route::post('/paypal-donate/{transactionId}', [App\Http\Controllers\Web\PayPalPaymentController::class, 'processDonation'])->middleware('throttle:10,1')->name('paypal.donate.process');

// PayPal Connect OAuth Routes
Route::middleware('auth')->group(function () {
    Route::get('/paypal/connect', [App\Http\Controllers\PayPalConnectController::class, 'initiateOAuth'])->name('paypal.connect');
    Route::post('/paypal/disconnect', [App\Http\Controllers\PayPalConnectController::class, 'disconnect'])->name('paypal.disconnect');
});

// OAuth callback must be accessible without auth (PayPal redirects here)
// Security is handled via state token validation in the controller
Route::get('/paypal/callback', [App\Http\Controllers\PayPalConnectController::class, 'handleCallback'])->name('paypal.callback');


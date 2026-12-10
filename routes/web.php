<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ahDashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MemberHomeController;
use App\Http\Controllers\MemberSuggestionsController;
use App\Http\Controllers\PasswordResetLinkController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentRequestController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\SetNewPasswordController;
use App\Http\Controllers\SetPasswordController;
use App\Http\Middleware\CheckRideChatAccess;
use App\Http\Middleware\EnsureHasApprovedMembership;
use App\Livewire\RideChat;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/profiel', function () {
    return view('profiel');
})->name('profiel')->middleware('auth');

Route::post('/aanmelden', [RequestController::class, 'store'])->name('form.submit');

Route::get('/requestform', function () {
    return view('requestform');
})->name('requestform');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

Route::get('/dashboard', [AdminDashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('role:beheerder');

Route::get('/aanvragen', [AdminDashboardController::class, 'showRequests'])
    ->name('aanvragen')
    ->middleware('role:beheerder');

Route::get('/AHdashboard', [ahDashboardController::class, 'index'])
    ->name('AHdashboard')
    ->middleware('role:beheerder');

Route::post('/winkel-dashboard/kortingscode', [ahDashboardController::class, 'storeDiscount'])
    ->middleware('auth')
    ->name('winkel.korting.opslaan');

/**
- Routes voor de rides.
 */
Route::get('/ritten', [RideController::class, 'index'])->name('ritten.index')->middleware(['auth', EnsureHasApprovedMembership::class]);
Route::get('/ritten/melden', [RideController::class, 'create'])->name('ritten.create')->middleware(['auth', EnsureHasApprovedMembership::class]);
Route::get('/ritten/{id}', [RideController::class, 'show'])->name('ritten.show')->middleware(['auth', EnsureHasApprovedMembership::class]);
Route::post('/ritten', [RideController::class, 'store'])->name('ritten.store')->middleware(['auth', EnsureHasApprovedMembership::class]);
Route::post('/ritten/joinRide/{id}', [RideController::class, 'joinRide'])->name('ritten.join')->middleware(['auth', EnsureHasApprovedMembership::class]);

Route::patch('/rides/{ride}/passengers/{membership}', [RideController::class, 'updatePassengerStatus'])
    ->name('rides.passengers.update')->middleware(['auth', EnsureHasApprovedMembership::class]);

Route::get('/ritten/{ride}/chat', RideChat::class)
    ->name('ritten.chat')
    ->middleware(['auth', CheckRideChatAccess::class]);

Route::get('/ritten/{ride}/boodschappenlijst/{shoppingList}', [RideController::class, 'showShoppingList'])
    ->name('ritten.shopping-lists.show');

/**
- END - Routes voor de rides.
 */
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/admin/gebruikers/{user}/goedkeuren', [AdminDashboardController::class, 'approveUser'])->name('user.approve');
Route::post('/admin/gebruikers/{user}/afkeuren', [AdminDashboardController::class, 'rejectUser'])->name('user.reject');
Route::get('/reset-password/{token}', [SetPasswordController::class, 'create'])->name('password.reset');
Route::post('/reset-password', [SetPasswordController::class, 'store'])->name('password.update');
Route::get('/home', [MemberHomeController::class, 'index'])->name('home');

Route::get('/ledenbeheren', [AdminDashboardController::class, 'showMembers'])
    ->name('ledenbeheren')
    ->middleware('role:beheerder');

Route::delete('/ledenbeheren/{id}/verwijderen', [AdminDashboardController::class, 'destroy'])
    ->name('admin.members.destroy')
    ->middleware('role:beheerder');

Route::get('/ledenbeheren/{id}', [AdminDashboardController::class, 'showMember'])
    ->name('admin.members.show')
    ->middleware('role:beheerder');

Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/reset-password/{token}', [SetNewPasswordController::class, 'create'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [SetNewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.update');

Route::get('/ledensuggesties', [MemberSuggestionsController::class, 'create'])
    ->middleware('auth')
    ->name('suggesties.create');

Route::post('/ledensuggesties', [MemberSuggestionsController::class, 'store'])
    ->middleware('auth')
    ->name('suggesties.store');

Route::middleware(['auth'])->group(function () {
    Route::post('/betalen', [PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::get('/betalen/succes', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/betalen/annuleren', [PaymentController::class, 'cancel'])->name('payment.cancel');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/payment-requests/create', [PaymentRequestController::class, 'create'])->name('request.create');
    Route::post('/payment-requests', [PaymentRequestController::class, 'store'])->name('request.store');
});

Route::post('tikkie/webhook', [PaymentRequestController::class, 'handleWebhook']);

// 🚗 Één centrale route voor het admin dashboard
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('admin.dashboard');

Route::delete('/admin/suggestions/{id}', [AdminDashboardController::class, 'destroySuggestion'])
    ->middleware(['auth'])
    ->name('admin.suggestions.destroy');

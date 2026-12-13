<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'market.home')->name('home');
Route::get('/kham-pha', [ListingController::class, 'index'])->name('listings.index');
Route::get('/tin-dang/{listing}', [ListingController::class, 'show'])->whereNumber('listing')->name('listings.show');
Route::get('/tin-dang/{listing}/anh/{index}', [ListingController::class, 'image'])->whereNumber(['listing', 'index'])->name('listings.image');

Route::middleware('guest')->group(function () {
    Route::view('/dang-nhap', 'auth.login')->name('login');
    Route::post('/dang-nhap', [AccountController::class, 'login'])->middleware('throttle:8,1');
    Route::view('/dang-ky', 'auth.register')->name('register');
    Route::post('/dang-ky', [AccountController::class, 'register'])->middleware('throttle:8,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/dang-xuat', [AccountController::class, 'logout'])->name('logout');
    Route::view('/dang-tin', 'market.create')->name('listings.create');
    Route::post('/dang-tin', [ListingController::class, 'store'])->middleware('throttle:12,1')->name('listings.store');
    Route::get('/tin-cua-toi', [ListingController::class, 'mine'])->name('listings.mine');
    Route::get('/da-luu', [ListingController::class, 'saved'])->name('listings.saved');
    Route::get('/tin-dang/{listing}/tiep-tuc/{action}', [ListingController::class, 'intent'])->whereNumber('listing')->whereIn('action', ['luu', 'lien-he'])->name('listings.intent');
    Route::put('/tin-dang/{listing}/luu', [ListingController::class, 'save'])->whereNumber('listing')->name('listings.save');
    Route::delete('/tin-dang/{listing}/luu', [ListingController::class, 'unsave'])->whereNumber('listing');
    Route::get('/tai-khoan', [AccountController::class, 'profile'])->name('account');
    Route::patch('/tai-khoan', [AccountController::class, 'update'])->name('account.update');
    Route::patch('/tin-dang/{listing}/trang-thai', [ListingController::class, 'updateStatus'])->whereNumber('listing')->name('listings.status');
    Route::post('/tin-dang/{listing}/lien-he', [ConversationController::class, 'start'])->whereNumber('listing')->middleware('throttle:20,1')->name('messages.start');
    Route::get('/tin-nhan', [ConversationController::class, 'index'])->name('messages.index');
    Route::get('/thong-bao', [ConversationController::class, 'notifications'])->name('notifications');
    Route::get('/tin-nhan/{conversation}', [ConversationController::class, 'show'])->whereNumber('conversation')->name('messages.show');
    Route::post('/tin-nhan/{conversation}', [ConversationController::class, 'reply'])->whereNumber('conversation')->middleware('throttle:30,1')->name('messages.reply');
});

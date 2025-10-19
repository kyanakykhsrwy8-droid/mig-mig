<?php

use App\Http\Controllers\auth\ForgetPasswordController;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\auth\RegisterController;
use App\Http\Controllers\course\CourseController;
use App\Http\Controllers\dashboard\SettingController;
use App\Http\Controllers\pages\AboutController;
use App\Http\Controllers\pages\ContactController;
use App\Http\Controllers\pages\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\NoteCommentController;
// routes/web.php
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;  // این خط را اضافه کنید اگر هنوز کنترلر Checkout ایجاد نکرده‌اید

// روت برای صفحه پرداخت (Checkout)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/payment/process', [CheckoutController::class, 'process'])->name('payment.process');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::get('/storage/{path}', function ($path) {
    $full = storage_path('app/public/'. $path);
    abort_unless(file_exists($full), 404);
    return response()->file($full);
})->where('path','.*');

Route::post('/notes/{note}/comment', [NoteCommentController::class, 'store'])
    ->middleware('auth:clients')
    ->name('notes.comment');

Route::get('/notes', [NoteController::class,'index'])->name('notes.index');

// عملیات‌هایی که نیاز به لاگین دارند
Route::middleware('auth:clients')->group(function(){
    Route::post('/notes', [NoteController::class,'store'])->name('notes.store');
    Route::post('/notes/{note}/comment', [NoteController::class,'comment'])->name('notes.comment');
    Route::post('/notes/{note}/like', [NoteController::class,'toggleLike'])->name('notes.like');
    Route::delete('/notes/{note}', [NoteController::class,'destroy'])->name('notes.destroy');
});
/*
 * get ->read
 * post -> store in database
 * put/patch -> update rows in database
 * delete -> destroy
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', AboutController::class)->name('about');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact_post');


Route::get('/courses', [CourseController::class, 'index'])->name('courses');
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('single_course');


Route::prefix('auth')->group(function () {
    Route::get('/forget_password', [ForgetPasswordController::class, 'index'])->name('forget_password');
    Route::post('/forget_password', [ForgetPasswordController::class, 'update'])->name('forget_password_post');


    Route::get('/reset_password/{link}', [ForgetPasswordController::class, 'reset_password'])->name('reset_password');
    Route::post('/reset_password', [ForgetPasswordController::class, 'store'])->name('reset_password_post');

    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login_post');
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register_post');
});

Route::prefix('profile')->middleware('client_login')->group(function () {
    Route::get('/', [SettingController::class, 'index'])->name('dashboard');
    Route::post('/', [SettingController::class, 'update'])->name('profile_edit');

});


Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});

use App\Http\Controllers\SupportChatController;
Route::get('/support/chat', [SupportChatController::class, 'index'])->name('support.chat');
Route::get('/support/chat/fetch', [SupportChatController::class, 'fetch'])->name('support.fetch');
Route::post('/support/chat/send', [SupportChatController::class, 'send'])->name('support.send');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{courseId}/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart/{courseId}/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clearCart'])->name('cart.clear');

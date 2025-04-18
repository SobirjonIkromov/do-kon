<?php

use App\Http\Controllers\DownloadController;
use Illuminate\Support\Facades\Route;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TelegramBotController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\NotificationController;


// Foydalanuvchi autentifikatsiyalangan bo'lsa, bildirishnomalar yo'lini qo'shish


// Autentifikatsiya yo'llari
Auth::routes();

// Logout route
Route::get('logout', function () {
    Auth::logout(); // Foydalanuvchini tizimdan chiqarish
    return redirect()->route('login'); // Login sahifasiga yo'naltirish
})->name('logout');

// Admin paneli uchun resursli yo'l (products uchun)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class);
    // Admin mahsulotlarni qidirish uchun AJAX yo'li
    Route::get('products/search/ajax', [ProductController::class, 'search'])->name('products.search.ajax');
});



Route::get('/admin/download/{filename}', [DownloadController::class, 'download'])->name('admin.download');

Route::get('/admin/notifications', [NotificationController::class, 'index'])->name('admin.notifications');
Route::post('/admin/notifications/reply', [NotificationController::class, 'reply'])->name('admin.notifications.reply');
Route::get('/admin/unread-count', [NotificationController::class, 'unreadCount'])->name('admin.notifications.unreadCount');
// Xabarni o'qilgan deb belgilash uchun route


// Telegram webhookni sozlash
Route::get('setwebhook', function() {
    $webhookUrl = env('TELEGRAM_WEBHOOK_URL');
    Telegram::setWebhook(['url' => $webhookUrl]); // Bu URL doimiy emas, ngrok'da har safar yangilanadi
});

// Asosiy sahifa
Route::get('/', [HomeController::class, 'index'])->name('home');

// Mahsulotlar ro'yxatini ko'rsatish uchun yo'l
Route::get('products', [ProductController::class, 'index'])->name('products.index');

// Mahsulotni o'chirish
Route::delete('products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

// Mahsulotni tahrirlash
Route::get('products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');

// Mahsulotni yangilash
Route::put('products/{id}', [ProductController::class, 'update'])->name('products.update');

// Maxfiy sahifa (faqat autentifikatsiya qilingan foydalanuvchilarga)
Route::get('/protected', function () {
    if (Auth::check()) {
        return 'Siz tizimga kirgansiz!';
    }
    return redirect('login');
});
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/home', function () {
    return view('home');
});

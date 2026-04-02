<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/subscription', function () {
    return view('subscription');
})->middleware(['auth', 'verified'])->name('subscription');

Route::get('/subscription/checkout', function (Request $request) {
    return $request->user()
        ->newSubscription('Premium mensal ', 'price_1THcYTCphBaSFM7n6wKr7l8q')
        ->checkout([
            'success_url' => route('checkout.success'),
            'cancel_url' => route('checkout.cancel'),
        ]);
})->name('subscription.checkout');

Route::get('/checkout/success', function (Request $request) {
    dd('subscription successfully');
})->name('checkout.success');

Route::get('/checkout/cancel', function (Request $request) {
    dd('subscription cancelled');
})->name('checkout.cancel');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

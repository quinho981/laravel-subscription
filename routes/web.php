<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Cashier\Http\Controllers\WebhookController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/webhook', [WebhookController::class, 'handleWebhook']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::prefix('checkout')->group(function () {
        Route::get('/success', function (Request $request) {
            return redirect()
                ->route('subscription')
                ->with('success', 'Assinatura realizada com sucesso!');
        })->name('checkout.success');
        Route::get('/cancel', function (Request $request) {
            return redirect()
                ->route('subscription')
                ->with('cancel', 'Assinatura cancelada com sucesso!');
        })->name('checkout.cancel');
    });

    Route::prefix('subscription)')->group(function () {
        Route::get('/', function () {
            return view('subscription');
        })->name('subscription');

        Route::get('/checkout', function (Request $request) {
            return $request->user()
                ->newSubscription('premium', request('price_id'))
                ->allowPromotionCodes()
                ->checkout([
                    'success_url' => route('checkout.success'),
                    'cancel_url' => route('checkout.cancel'),
                ]);
        })->name('subscription.checkout');
    });

    
});

require __DIR__.'/auth.php';

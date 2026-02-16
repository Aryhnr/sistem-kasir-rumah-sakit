<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Cashier\TransactionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Marketing\VoucherController;
use App\Http\Controllers\Marketing\MarketingDashboardController;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });
    
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Dashboard - redirect based on role
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        if ($user->isMarketing()) {
            return redirect()->route('marketing.dashboard');
        }
        
        if ($user->isCashier()) {
            return redirect()->route('cashier.transactions.create');
        }
        
        return redirect()->route('login');
    })->name('dashboard');
    
    /*
    |--------------------------------------------------------------------------
    | Marketing Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('marketing')->name('marketing.')->middleware('marketing')->group(function () {
        // Dashboard
        Route::get('/dashboard', [MarketingDashboardController::class, 'index'])
            ->name('dashboard');
        
        // Voucher Management (CRUD)
        Route::resource('vouchers', VoucherController::class)->except(['show']);
    });
    
    /*
    |--------------------------------------------------------------------------
    | Cashier Routes
    |--------------------------------------------------------------------------
    */


    Route::prefix('cashier')
        ->name('cashier.')
        ->middleware(['auth', 'cashier'])
        ->group(function () {

            Route::resource('transactions', TransactionController::class)
                ->only(['index', 'create', 'store', 'show']);
            Route::get('transactions/{transaction}/pdf', [TransactionController::class, 'pdf'])->name('transactions.pdf');


    });


});
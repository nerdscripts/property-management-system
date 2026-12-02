<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\PaymentController;

Route::get('/', function(){ return view('welcome'); });
Auth::routes(['verify' => true]);
Route::middleware(['auth','verified'])->group(function(){
    Route::get('/dashboard', function(){ return view('dashboard'); })->name('dashboard');
    Route::get('/2fa/setup', [TwoFactorController::class,'showSetup'])->name('2fa.setup');
    Route::post('/2fa/confirm', [TwoFactorController::class,'confirm'])->name('2fa.confirm');
    Route::get('/2fa/verify', function(){ return view('auth.2fa.verify'); })->name('2fa.verify.show');
    Route::post('/2fa/verify', [TwoFactorController::class,'verify'])->name('2fa.verify');
    Route::post('/gdpr/export', [App\Http\Controllers\GdprController::class,'export'])->name('gdpr.export');
    Route::post('/gdpr/erase', [App\Http\Controllers\GdprController::class,'erase'])->name('gdpr.erase');
    Route::middleware('2fa')->group(function(){
        Route::resource('properties', PropertyController::class);
        Route::resource('tenants', TenantController::class);
        Route::resource('leases', LeaseController::class);
        Route::resource('payments', PaymentController::class);
    });
});

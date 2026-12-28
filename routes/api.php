<?php

use App\Http\Controllers\Api\v1\UserController;
use App\Http\Controllers\Api\v1\MinerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group([
    'prefix' => 'auth'
], function ($router) {

    Route::get('/email/verify/{id}/{hash}', [UserController::class, 'verifyEmail'])
        ->name('verification.verify');

    // Resend link to verify email
    Route::post('/email/verify/resend', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Verification link sent!');
    })->middleware(['auth:api'])->name('verification.send');


    Route::post('login', [UserController::class, 'login'])->name('auth.login');
    Route::post('logout', [UserController::class, 'logout'])->name('auth.logout');
    Route::post('refresh', [UserController::class, 'refresh'])->name('auth.refresh');
    // NDA: referral-assisted registration route omitted.
    Route::patch('update/{user}', [UserController::class, 'update'])->name('auth.update');
    Route::get('me', [UserController::class, 'me'])->name('auth.me');
    // NDA: referral lookup route omitted.

});
//
// NDA: private domain routes and document endpoints omitted.

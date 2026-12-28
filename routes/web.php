<?php

use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/test', function () {
//    $binance = app(\Binance\API::class);
//    $miningPool = app(\App\Contracts\MiningPoolContract::class);
////    dd($binance->prices());
//
////    dd($binance->miningProfit());
////    dd(\App\Models\DailyMining::lastWeek()->sum('value'));
// NDA: commercial debugging example omitted.

//    return (new \App\Http\Resources\UserResource(User::find(2)));
phpinfo();
//    \App\Jobs\GoMineJob::dispatch(app(\App\Contracts\MiningPoolContract::class));
// NDA: commercial job example omitted.

});

//Route::screen('/admin', \App\Orchid\Screens\PlatformScreen::class);
//
Route::get('/{path}', function () {
    return view('index');
})->where('path', '.*');

//
//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

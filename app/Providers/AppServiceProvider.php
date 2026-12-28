<?php

namespace App\Providers;

use App\Contracts\MiningPoolContract;
use App\Service\Binance as BinanceService;
use App\Service\MiningPool;
use Binance\API as BinanceAPI;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        app()->singleton(BinanceAPI::class, fn() => new BinanceService(config('binance.api_key', ''), config('binance.secret', '')));
	app()->alias(MiningPoolContract::class, 'miningPool');
        if (config('binance.block_mining')) {
            app()->singleton(
                MiningPoolContract::class,
                fn() => new class(app(BinanceAPI::class)) extends MiningPool {
                    public function getTodayMoney(): float
                    {
                        return 0;
                    }
                });
        } else {
        app()->singleton(MiningPoolContract::class, MiningPool::class);
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        //
    }

    public function provides()
    {
        return [MiningPoolContract::class, 'miningPool'];
    }
}

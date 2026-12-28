<?php

namespace App\Service;

use App\Contracts\MiningPoolContract;
use App\Models\Power;
use Binance\API;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

class MiningPool implements MiningPoolContract
{

    private API $binance;

    public function __construct(API $binance)
    {
        $this->binance = $binance;
        $this->response = $this->getProfitResponse();
    }

    public function getTodayMoney(): float
    {
        if(App::environment('local')){
            return static::getFakeTodayMoney();
        }
        return $this->getYesterdayCoinProfit();
    }

    protected function getProfitResponse()
    {
        return Cache::tags(['binance', 'profit'])->remember(
            'binance.profit.' . Carbon::today()->toDateString(),
            config('binance.profit.cache.lifetime', 60 * 60),
            fn() => $this->binance->dailyMiningProfit()
        );
    }

    public function getData()
    {
        return collect($this->getProfitResponse()['data']);
    }

    public function getYesterdayProfits()
    {
        return $this->getData()['profitYesterday'];
    }

    public function getYesterdayCoinProfit($v = 'ETH')
    {
        return $this->getYesterdayProfits()[$v];
    }

    public static function getFakeTodayMoney(): float|int
    {
        // NDA: internal simulation constants omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }

    public function getCoinInDollar(float $value, string $coinName = 'ETH'): float
    {
        $price = $this->getLastPriceForPair($coinName . 'USDT');
        return $value * $price;
    }

    public function getDollarInCoin(float $value, string $coinName = 'ETH'): float
    {
        $price = $this->getLastPriceForPair($coinName . 'USDT');
        return $value / $price;
    }

    function getLastPriceForPair(string $pair): float
    {
        return Cache::tags(['binance', 'price'])->remember(
            'binance.price.' . $pair . '.' . Carbon::today()->toDateString(),
            config('binance.price.cache.lifetime', 10 * 60),
            fn() => (float)$this->binance->price($pair)
        );
    }
}

<?php

namespace App\Contracts;

interface MiningPoolContract
{
    public function getTodayMoney(): float;

    public function getCoinInDollar(float $value, string $coinName = 'ETH'): float;

    public function getDollarInCoin(float $value, string $coinName = 'ETH'): float;
}
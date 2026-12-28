<?php

namespace App\Service;

use Binance\API;
use Carbon\Carbon;

class Binance extends API
{

//    public function

    public function dailyMiningProfit(): array
    {
        // NDA: production account and external request details omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');

    }
}
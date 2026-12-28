<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class DailyMining extends Model
{
    use HasFactory;

    protected $fillable = ['value', 'created_at'];

    public static function lastWeek()
    {
        $today = App::environment('local') ? Carbon::today()->addDays(DailyMining::count()) : Carbon::today();
        return cache()->tags(['mining', 'profit'])->remember(
            'cache.mining.week.' . $today->toDateString(),
            config('binance.profit.cache.lifetime', 24 * 60 * 60),
            function () use ($today){
                return self::where('created_at', '>=', $today->subWeek())->get();
            }
        );
    }

    public static function lastDay()
    {
        $today = App::environment('local') ? Carbon::today()->addDays(DailyMining::count()) : Carbon::today();
        return cache()->tags(['mining', 'profit'])->remember(
            'cache.mining.day.' . $today->toDateString(),
            config('binance.profit.cache.lifetime', 24 * 60 * 60),
            function () use ($today) {
                return static::where('created_at', '>=', $today->subDay())->get()->last()?->value ?? 0;
            }
        );
    }

}

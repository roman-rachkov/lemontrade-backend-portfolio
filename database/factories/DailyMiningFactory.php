<?php

namespace Database\Factories;

use App\Models\DailyMining;
use App\Service\MiningPool;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class DailyMiningFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = DailyMining::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        return [
            'value' => MiningPool::getFakeTodayMoney(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function ($item){
            $item->created_at = Carbon::today()->subDays($item->id);
            $item->save();
        });
    }
}

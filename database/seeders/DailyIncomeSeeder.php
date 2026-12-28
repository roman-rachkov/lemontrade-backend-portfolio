<?php

namespace Database\Seeders;

use App\Models\DailyMining;
use Illuminate\Database\Seeder;

class DailyIncomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DailyMining::factory(3000)->create();
    }
}

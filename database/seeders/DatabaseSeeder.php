<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Redis;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Public snapshot: destructive cache flush omitted.
        $this->call([
            UserSeeder::class,
            // NDA: referral-related seeding omitted.
        ]);
    }
}


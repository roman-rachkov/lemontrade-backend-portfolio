<?php

namespace App\Jobs;

use App\Contracts\MiningPoolContract;
use App\Models\DailyMining;
use App\Models\Miner;
use App\Models\Power;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UsersWeeklyPayoutsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private MiningPoolContract $poolContract;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // NDA: internal selection and dispatch rules omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }



}

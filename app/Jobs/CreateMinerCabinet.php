<?php

namespace App\Jobs;

use App\Models\Manager;
use App\Models\Miner;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;

class CreateMinerCabinet implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private Miner $miner;

//    public $tries = 25;
//    public int $power;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Miner $miner)
    {
        $this->miner = $miner;
//        $this->power = $power;
    }

//    public function retryUntil()
//    {
//        return now()->addMinutes(60);
//    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // NDA: referral tree placement and qualification omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }
}

<?php

namespace App\Jobs;

use App\Contracts\MiningPoolContract;
use App\Models\Miner;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UserWeeklyPayoutJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private Miner $miner;
    private MiningPoolContract $poolContract;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Miner $miner, MiningPoolContract $poolContract)
    {
        //
        $this->miner = $miner;
        $this->poolContract = $poolContract;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // NDA: compensation calculation omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }

    private function completeMine()
    {
        // NDA: compensation calculation omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }
}

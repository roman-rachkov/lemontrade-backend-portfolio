<?php

namespace App\Jobs;

use App\Events\MinerUpdated;
use App\Models\DailyMining;
use App\Models\Miner;
use App\Models\Power;
use App\Service\MiningPool;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;

class MiningInJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private float $miningToday;
    private Miner $miner;
    private Miner $company;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Miner $miner, float $miningPeace)
    {
        $this->miner = $miner;
        // NDA: allocation calculation omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // NDA: allocation workflow omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }

    public function miningIn()
    {
        // NDA: allocation calculation omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }

    private function payoutBonus()
    {
        // NDA: compensation calculation omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }

}

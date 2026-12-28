<?php

namespace App\Jobs;

use App\Contracts\MiningPoolContract;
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

class GoMineJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public float $today;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(MiningPoolContract $miningPool)
    {
        // NDA: commercial calculation omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // NDA: distribution and compensation workflow omitted.
        throw new \LogicException('Unavailable in the public portfolio snapshot.');
    }
}

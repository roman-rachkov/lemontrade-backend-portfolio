<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Contracts\MeasurementSource;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Connection;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

final class ImportMeasurements implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [10, 30, 60];

    public function handle(MeasurementSource $source, Connection $db): void
    {
        // Validate the entire input before any writes. Retries reuse stable source IDs.
        $batch = [];
        foreach ($source->read() as $measurement) {
            $batch[$measurement->externalId] = $measurement->toRow();
        }
        if ($batch === []) {
            return;
        }

        $db->transaction(function () use ($batch, $db): void {
            foreach (array_chunk(array_values($batch), 150) as $chunk) {
                $db->table('measurements')->upsert($chunk, ['external_id'], ['recorded_at', 'value']);
            }
        });
    }
}

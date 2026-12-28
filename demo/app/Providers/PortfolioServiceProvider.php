<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\MeasurementSource;
use App\Jobs\ImportMeasurements;
use App\Services\FixtureMeasurementSource;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Database\Connection;
use Illuminate\Support\ServiceProvider;

final class PortfolioServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MeasurementSource::class, fn () => new FixtureMeasurementSource(__DIR__.'/../../fixtures/measurements.json'));
        $this->app->bind(Connection::class, fn ($app) => $app['db']->connection());
    }

    public function boot(): void
    {
        $this->app->afterResolving(Schedule::class, static function (Schedule $schedule): void {
            $schedule->job(new ImportMeasurements(), 'imports')->hourly()->withoutOverlapping();
        });
    }
}

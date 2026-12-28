<?php

declare(strict_types=1);

use App\Jobs\ImportMeasurements;
use App\Services\FixtureMeasurementSource;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\Schema\Blueprint;

require __DIR__.'/../vendor/autoload.php';

function check(bool $ok, string $reason): void
{
    if (!$ok) {
        throw new RuntimeException($reason);
    }
}

$db = new Manager();
$db->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
$conn = $db->getConnection();
$conn->getSchemaBuilder()->create('measurements', static function (Blueprint $table): void {
    $table->string('external_id', 48)->primary();
    $table->date('recorded_at');
    $table->unsignedInteger('value');
});
$job = new ImportMeasurements();
$sample = new FixtureMeasurementSource(__DIR__.'/../fixtures/measurements.json');
$job->handle($sample, $conn);
check($conn->table('measurements')->count() === 2, 'expected two rows on first import');
$job->handle($sample, $conn);
check($conn->table('measurements')->count() === 2, 'replay must not duplicate rows');

$file = tempnam(sys_get_temp_dir(), 'measurement-test');
if ($file === false) {
    throw new RuntimeException('could not create fixture');
}
try {
    file_put_contents($file, '[{"external_id":"demo-001","recorded_at":"2026-01-19","value":30}]');
    $job->handle(new FixtureMeasurementSource($file), $conn);
    check((int) $conn->table('measurements')->where('external_id', 'demo-001')->value('value') === 30, 'replay can refresh existing record');

    file_put_contents($file, '[{"external_id":"fresh","recorded_at":"2026-01-20","value":5},{"external_id":"invalid","recorded_at":"2026-02-31","value":7}]');
    try {
        $job->handle(new FixtureMeasurementSource($file), $conn);
        throw new RuntimeException('invalid input unexpectedly accepted');
    } catch (InvalidArgumentException $expected) {
        check($conn->table('measurements')->count() === 2, 'bad input cannot leave partial writes');
    }
} finally {
    unlink($file);
}
echo "OK: first import, replay, refresh, validation before writing.\n";

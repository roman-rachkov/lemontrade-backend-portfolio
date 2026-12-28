# Lemontrade · Laravel backend portfolio sample

This is a standalone, sanitized portfolio adaptation of work on a Laravel MVP.
It shows the backend shape I used: a source adapter behind a contract, a scheduled
Laravel queue job, and persistence isolated from the integration. The domain in
this sample is synthetic measurements. The original implementation, clients'
data and commercial rules are not included. The sample uses no real credentials
or network calls during the tests.

## Walkthrough

- `MeasurementSource` separates acquisition from queue processing.
- `FixtureMeasurementSource` validates a local, deterministic dataset.
- `ImportMeasurements` retries through the queue and safely replays an import
  using a stable key and transactional upserts.
- `PortfolioServiceProvider` shows hourly scheduling and dependency bindings
  in an existing Laravel application. The standalone sample has no deployed worker.

## Run locally

Requires PHP 8.4+, Composer and PDO SQLite.

```sh
composer install
composer test
```

The test uses an in-memory SQLite database and runs the real job handler. It
covers a first import, a replay, a corrected value, and rejection of an invalid
batch before any database writes.

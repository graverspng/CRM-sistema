<?php

use App\Services\MuitaDataImporter;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('muita:sync', function () {
    $importer = app(MuitaDataImporter::class);
    $data = $importer->fetchData();

    if (!$data) {
        $this->error('No data available from API or local fallback.');
        return;
    }

    $stats = $importer->sync($data);

    $this->info(sprintf(
        'Synced %d cases, %d vehicles, %d parties, %d users.',
        $stats['cases'],
        $stats['vehicles'],
        $stats['parties'],
        $stats['users']
    ));
})->purpose('Sync data from the muita API endpoint');

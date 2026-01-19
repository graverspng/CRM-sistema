<?php

namespace Database\Seeders;

use App\Services\MuitaDataImporter;
use Illuminate\Database\Seeder;

class JsonDataSeeder extends Seeder
{
    public function run(): void
    {
        $importer = app(MuitaDataImporter::class);
        $data = $importer->fetchData();

        if (!$data) {
            $this->command?->warn('No seed data available from API or local file.');
            return;
        }

        $stats = $importer->sync($data);

        $this->command->info(sprintf(
            'Seeded %d cases, %d vehicles, %d parties, %d users.',
            $stats['cases'],
            $stats['vehicles'],
            $stats['parties'],
            $stats['users']
        ));
    }
}

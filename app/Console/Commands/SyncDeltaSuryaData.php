<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DeltaSuryaApiService;

class SyncDeltaSuryaData extends Command
{
    protected $signature = 'api:sync-deltasurya';
    protected $description = 'Sync insurances and procedures from Delta Surya API';

    public function handle(DeltaSuryaApiService $apiService): int
    {
        $this->info('Starting data synchronization from Delta Surya API...');
        $this->newLine();

        try {
            $apiService->syncAllData();
            
            $this->newLine();
            $this->info('Data synchronized successfully!');
            $this->info('  - Insurances: ' . \App\Models\Insurance::count());
            $this->info('  - Procedures: ' . \App\Models\Procedure::count());
            $this->info('  - Prices: ' . \App\Models\ProcedurePrice::count());

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->newLine();
            $this->error('Sync Failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DeltaSuryaApiService;

class TestDeltaSuryaApi extends Command
{
    protected $signature = 'api:test-deltasurya';
    protected $description = 'Test Delta Surya API connection';

    public function handle(DeltaSuryaApiService $apiService): int
    {
        $this->info('Testing Delta Surya API...');
        $this->newLine();

        try {
            // Test 1: Authentication
            $this->info('1. Testing authentication...');
            $token = $apiService->authenticate();
            $this->info('Token: ' . substr($token, 0, 50) . '...');
            $this->newLine();

            // Test 2: Get Insurances
            $this->info('2. Testing get insurances...');
            $insurances = $apiService->getInsurances();
            $this->info('Found ' . count($insurances) . ' insurances');
            $this->table(
                ['ID', 'Name'],
                array_map(fn($i) => [
                    substr($i['id'], 0, 20) . '...',
                    $i['name']
                ], array_slice($insurances, 0, 5))
            );
            $this->newLine();

            // Test 3: Get Procedures
            $this->info('3. Testing get procedures...');
            $procedures = $apiService->getProcedures();
            $this->info('Found ' . count($procedures) . ' procedures');
            $this->table(
                ['ID', 'Name'],
                array_map(fn($p) => [
                    substr($p['id'], 0, 20) . '...',
                    $p['name']
                ], array_slice($procedures, 0, 5))
            );
            $this->newLine();

            // Test 4: Get Procedure Prices
            if (count($procedures) > 0) {
                $firstProcedure = $procedures[0];
                $this->info('4. Testing get prices for: ' . $firstProcedure['name']);
                $prices = $apiService->getProcedurePrices($firstProcedure['id']);
                $this->info('Found ' . count($prices) . ' prices');
                
                if (count($prices) > 0) {
                    $this->table(
                        ['Price', 'Valid From', 'Valid To'],
                        array_map(fn($pr) => [
                            'Rp ' . number_format($pr['unit_price'] ?? 0, 0, ',', '.'),
                            $pr['start_date']['formatted'] ?? 'N/A',
                            $pr['end_date']['formatted'] ?? 'N/A'
                        ], array_slice($prices, 0, 3))
                    );
                }
            }

            $this->newLine();
            $this->info('All API tests passed!');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->newLine();
            $this->error('API Test Failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class DeltaSuryaApiService
{
    private string $baseUrl;
    private string $email;
    private string $password;

    // ambil data config dari services.php
    public function __construct()
    {
        $this->baseUrl = config('services.deltasurya.base_url');
        $this->email = config('services.deltasurya.email');
        $this->password = config('services.deltasurya.password');
    }

    /**
     * Autentikasi ke API Delta Surya untuk mendapatkan bearer token
     */
    public function authenticate(): string
    {
        try {
            // Cek apakah token sudah ada di cache
            $cachedToken = Cache::get('deltasurya_api_token');
            if ($cachedToken) {
                Log::info('Delta Surya API: Using cached token');
                return $cachedToken;
            }

            // Request token baru ke endpoint /auth
            Log::info('Delta Surya API: Requesting new token');
            $response = Http::post("{$this->baseUrl}/auth", [
                'email' => $this->email,
                'password' => $this->password,
            ]);

            if ($response->failed()) {
                throw new Exception('Authentication failed: ' . $response->body());
            }

            // ambil token dari response
            $data = $response->json();
            $token = $data['access_token'];
            $expiresIn = $data['expires_in'];

            // Cache token selama 23 jam (untuk safety margin)
            $cacheMinutes = floor($expiresIn / 60) - 60; // 23 jam
            Cache::put('deltasurya_api_token', $token, now()->addMinutes($cacheMinutes));

            Log::info('Delta Surya API: New token generated and cached');

            return $token;
        } catch (Exception $e) {
            Log::error('Delta Surya API Authentication Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get daftar asuransi dari API
     */
    public function getInsurances(): array
    {
        try {
            // ambil token
            $token = $this->authenticate();

            // reqiesr GET ke /insurances dan return data json
            $response = Http::withToken($token)
                ->get("{$this->baseUrl}/insurances");

            if ($response->failed()) {
                throw new Exception('Failed to fetch insurances: ' . $response->body());
            }

            $data = $response->json();
            
            // Response format: { "insurances": [...] }
            return $data['insurances'] ?? $data['data'] ?? $data;
        } catch (Exception $e) {
            Log::error('Delta Surya API - Get Insurances Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get daftar tindakan medis dari API
     */
    public function getProcedures(): array
    {
        try {
            $token = $this->authenticate();

            $response = Http::withToken($token)
                ->get("{$this->baseUrl}/procedures");

            if ($response->failed()) {
                throw new Exception('Failed to fetch procedures: ' . $response->body());
            }

            $data = $response->json();
            
            return $data['procedures'] ?? $data['data'] ?? $data;
        } catch (Exception $e) {
            Log::error('Delta Surya API - Get Procedures Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get daftar harga untuk tindakan medis tertentu
     */
    public function getProcedurePrices(string $procedureId): array
    {
        try {
            $token = $this->authenticate();

            $response = Http::withToken($token)
                ->get("{$this->baseUrl}/procedures/{$procedureId}/prices");

            if ($response->failed()) {
                throw new Exception('Failed to fetch procedure prices: ' . $response->body());
            }

            $data = $response->json();
            
            // Response format bisa berbeda, handle berbagai kemungkinan
            return $data['prices'] ?? $data['data'] ?? $data;
        } catch (Exception $e) {
            Log::error('Delta Surya API - Get Procedure Prices Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Sinkronisasi semua data dari API ke database lokal
     */
    public function syncAllData(): void
    {
        try {
            Log::info('Starting API data synchronization...');

            // Sync insurances
            $this->syncInsurances();

            // Sync procedures dan prices
            $this->syncProcedures();

            Log::info('API data synchronization completed successfully');
        } catch (Exception $e) {
            Log::error('API Sync Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Sync insurances dari API ke database
     */
    private function syncInsurances(): void
    {
        $insurances = $this->getInsurances();

        foreach ($insurances as $insurance) {
            // cek id sudah ada? update, belum? insert
            \App\Models\Insurance::updateOrCreate(
                ['id' => $insurance['id']],
                [
                    'name' => $insurance['name'],
                ]
            );
        }

        Log::info('Synced ' . count($insurances) . ' insurances');
    }

    /**
     * Sync procedures dan prices dari API ke database
     */
    private function syncProcedures(): void
    {
        $procedures = $this->getProcedures();

        foreach ($procedures as $procedure) {
            $procedureModel = \App\Models\Procedure::updateOrCreate(
                ['id' => $procedure['id']],
                [
                    'name' => $procedure['name'],
                ]
            );

            $this->syncProcedurePrices($procedureModel->id);
        }

        Log::info('Synced ' . count($procedures) . ' procedures');
    }

    /**
     * Sync prices untuk satu procedure
     */
    private function syncProcedurePrices(string $procedureId): void
    {
        try {
            $prices = $this->getProcedurePrices($procedureId);

            foreach ($prices as $price) {
                \App\Models\ProcedurePrice::updateOrCreate(
                    ['id' => $price['id']],
                    [
                        'procedure_id' => $procedureId,
                        'unit_price' => $price['unit_price'],
                        'start_date' => $price['start_date']['value'] ?? null,
                        'end_date' => $price['end_date']['value'] ?? null,
                    ]
                );
            }

            Log::info("Synced " . count($prices) . " prices for procedure {$procedureId}");
        } catch (Exception $e) {
            Log::warning("Failed to sync prices for procedure {$procedureId}: " . $e->getMessage());
        }
    }
}
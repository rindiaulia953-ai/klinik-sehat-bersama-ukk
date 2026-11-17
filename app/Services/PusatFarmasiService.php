<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Log;

class PusatFarmasiService
{
    protected PendingRequest $http;

    public function __construct()
    {
        $this->http = Http::baseUrl(config('services.pusat_farmasi.url'))
            ->withHeaders([
                'x-api-key' => config('services.pusat_farmasi.key'),
                'Accept' => 'application/json',
            ])
            ->timeout(10);
    }

    public function getObatAcuan(): array
    {
        try {
            $response = $this->http->get('/klinik/obat-acuan');

            if ($response->successful()) {
                return $response->json('data') ?? $response->json() ?? [];
            }

            Log::warning('Pusat Farmasi Error: ' . $response->status());
            return []; 

        } catch (\Exception $e) {
            Log::error('Gagal koneksi ke Pusat Farmasi: ' . $e->getMessage());
            return []; 
        }
    }
}
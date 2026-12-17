<?php

namespace App\Services;

use App\Models\CacheEntry;
use App\Models\DailyStat;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DadataService
{
    private string $apiKey;
    private string $secretKey;
    private string $baseUrl = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs';
    private int $cacheTtl = 600;

    public function __construct()
    {
        $this->apiKey = config('services.dadata.api_key');
        $this->secretKey = config('services.dadata.secret_key');
    }

    public function normalize(string $type, string $query): array
    {
        $hash = hash('sha256', $type . $query);

        $cached = CacheEntry::where('request_type', $type)
            ->where('input_hash', $hash)
            ->where('expires_at', '>', now())
            ->first();

        if ($cached) {
            $this->updateStats(true);
            return ['result' => $cached->normalized_output, 'from_cache' => true];
        }

        $response = $this->callDadata($type, $query);

        if (isset($response['error'])) {
            $stale = CacheEntry::where('request_type', $type)
                ->where('input_hash', $hash)
                ->first();

            if ($stale) {
                $this->updateStats(true);
                return ['result' => $stale->normalized_output, 'from_cache' => true, 'stale' => true];
            }

            $this->updateStats(false);
            return ['result' => $response, 'from_cache' => false];
        }

        if (!empty($response)) {
            CacheEntry::updateOrCreate(
                ['request_type' => $type, 'input_hash' => $hash],
                ['normalized_output' => $response, 'expires_at' => now()->addSeconds($this->cacheTtl)]
            );
        }

        $this->updateStats(false);
        return ['result' => $response, 'from_cache' => false];
    }

    private function callDadata(string $type, string $query): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Token ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])
            ->timeout(5)
            ->retry(2, 200, function ($exception) {
                return $exception->response?->status() === 429;
            })
            ->post("{$this->baseUrl}/suggest/{$type}", [
                'query' => $query,
                'count' => 1,
            ]);

            if ($response->successful()) {
                return $response->json('suggestions')[0] ?? [];
            }

            Log::error('DaData API error', ['status' => $response->status()]);
            return ['error' => 'API error'];

        } catch (\Exception $e) {
            Log::error('DaData exception', ['message' => $e->getMessage()]);
            return ['error' => 'Service unavailable'];
        }
    }

    private function updateStats(bool $fromCache): void
    {
        $today = now()->toDateString();
        $stat = DailyStat::firstOrCreate(
            ['stat_date' => $today],
            ['total_requests' => 0, 'cache_hits' => 0, 'da_data_calls' => 0]
        );

        $stat->increment('total_requests');
        if ($fromCache) {
            $stat->increment('cache_hits');
        } else {
            $stat->increment('da_data_calls');
        }
    }
}
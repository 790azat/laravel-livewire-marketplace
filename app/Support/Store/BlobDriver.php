<?php

namespace App\Support\Store;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * JSON documents in a private Vercel Blob store, over its HTTP API
 * (the same calls the official @vercel/blob SDK makes).
 */
class BlobDriver implements Driver
{
    private const API_URL = 'https://vercel.com/api/blob/';

    private const API_VERSION = '13';

    private string $storeId;

    public function __construct(private string $token)
    {
        // Token format: vercel_blob_rw_<storeId>_<secret>
        $this->storeId = explode('_', $token)[3] ?? '';
    }

    public function get(string $key): ?array
    {
        $response = Http::withToken($this->token)
            ->timeout(10)
            ->get("https://{$this->storeId}.private.blob.vercel-storage.com/{$this->pathname($key)}", ['cache' => '0']);

        if ($response->status() === 404) {
            return null;
        }
        if (! $response->successful()) {
            throw new RuntimeException("Blob read failed for {$key}: HTTP {$response->status()}");
        }

        return $response->json();
    }

    public function put(string $key, array $data): void
    {
        $response = Http::withToken($this->token)
            ->timeout(15)
            ->withHeaders([
                'x-api-version' => self::API_VERSION,
                'x-vercel-blob-store-id' => $this->storeId,
                'x-vercel-blob-access' => 'private',
                'x-content-type' => 'application/json',
                'x-add-random-suffix' => '0',
                'x-allow-overwrite' => '1',
                'x-cache-control-max-age' => '60',
            ])
            ->withBody(json_encode($data, JSON_UNESCAPED_UNICODE), 'application/json')
            ->put(self::API_URL.'?'.http_build_query(['pathname' => $this->pathname($key)]));

        if (! $response->successful()) {
            throw new RuntimeException("Blob write failed for {$key}: HTTP {$response->status()} {$response->body()}");
        }
    }

    private function pathname(string $key): string
    {
        return "data/{$key}.json";
    }
}

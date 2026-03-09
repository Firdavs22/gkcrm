<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MangoService
{
    private string $apiKey;
    private string $apiSalt;
    private string $baseUrl = 'https://app.mango-office.ru/vpbx';

    public function __construct()
    {
        $this->apiKey = config('services.mango.api_key', '');
        $this->apiSalt = config('services.mango.api_salt', '');
    }

    /**
     * Generate signature: sha256(vpbx_api_key + json + vpbx_api_salt)
     */
    public function sign(string $json): string
    {
        return hash('sha256', $this->apiKey . $json . $this->apiSalt);
    }

    /**
     * Verify incoming webhook signature
     */
    public function verifySign(string $json, string $sign): bool
    {
        return hash_equals($this->sign($json), $sign);
    }

    /**
     * Get a temporary playback/download URL for a call recording.
     * Returns the redirect URL or null on failure.
     */
    public function getRecordingUrl(string $recordingId, string $action = 'play'): ?string
    {
        $json = json_encode([
            'recording_id' => $recordingId,
            'action' => $action,
        ]);

        try {
            $response = Http::asForm()
                ->withOptions(['allow_redirects' => false])
                ->post("{$this->baseUrl}/queries/recording/post", [
                    'vpbx_api_key' => $this->apiKey,
                    'sign' => $this->sign($json),
                    'json' => $json,
                ]);

            if ($response->status() === 302) {
                return $response->header('Location');
            }

            Log::warning('Mango recording request failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return null;

        } catch (\Exception $e) {
            Log::error('Mango recording error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Generate a direct GET link to recording (requires enabling in Mango LK).
     * Link format: /vpbx/queries/recording/link/{recording_id}/{action}/{api_key}/{timestamp}/{sign}
     */
    public function getRecordingLink(string $recordingId, string $action = 'play'): string
    {
        $timestamp = time();
        $sign = hash('sha256', $this->apiKey . $recordingId . $action . (string) $timestamp . $this->apiSalt);

        return "{$this->baseUrl}/queries/recording/link/{$recordingId}/{$action}/{$this->apiKey}/{$timestamp}/{$sign}";
    }

    /**
     * Normalize phone number for comparison — keep only digits.
     */
    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/[^\d]/', '', $phone);
        // If starts with 8 and is 11 digits, convert to 7
        if (strlen($digits) === 11 && str_starts_with($digits, '8')) {
            $digits = '7' . substr($digits, 1);
        }
        return $digits;
    }
}

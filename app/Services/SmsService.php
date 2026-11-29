<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SmsService
{
    /**
     * Send an SMS using the configured active provider.
     *
     * @return array{success: bool, message: string, data?: array<string, mixed>}
     */
    public function send(string $msisdn, string $message): array
    {
        if (! (bool) Setting::getValue('sms_enabled', false)) {
            return [
                'success' => false,
                'message' => 'SMS gateway is currently disabled.',
            ];
        }

        $provider = (string) Setting::getValue('sms_provider', 'gennet');

        return match ($provider) {
            'gennet' => $this->sendViaGenNet($msisdn, $message),
            default => [
                'success' => false,
                'message' => "Unsupported SMS provider: {$provider}",
            ],
        };
    }

    /**
     * Send a single SMS via GenNet Push SMS API v3.0.0.
     *
     * @return array{success: bool, message: string, data?: array<string, mixed>}
     */
    protected function sendViaGenNet(string $msisdn, string $message): array
    {
        $baseUrl = rtrim((string) Setting::getValue('sms_base_url', ''), '/');
        $apiToken = (string) Setting::getValue('sms_api_token', '');
        $sid = (string) Setting::getValue('sms_sid', '');

        if ($baseUrl === '' || $apiToken === '' || $sid === '') {
            return [
                'success' => false,
                'message' => 'GenNet SMS credentials (Base URL, API Token, or SID) are incomplete.',
            ];
        }

        try {
            $response = Http::acceptJson()
                ->timeout(15)
                ->post("{$baseUrl}/api/v3/send-sms", [
                    'api_token' => $apiToken,
                    'sid' => $sid,
                    'msisdn' => $msisdn,
                    'sms' => $message,
                    'csms_id' => Str::upper(Str::random(20)),
                ]);

            $payload = $response->json() ?? [];

            if ($response->successful() && (($payload['status'] ?? '') === 'SUCCESS' || ($payload['status_code'] ?? 0) === 200)) {
                return [
                    'success' => true,
                    'message' => 'SMS sent successfully.',
                    'data' => $payload,
                ];
            }

            return [
                'success' => false,
                'message' => $payload['error_message'] ?? ('SMS gateway error (HTTP ' . $response->status() . ').'),
                'data' => $payload,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Failed to connect to SMS gateway: ' . $e->getMessage(),
            ];
        }
    }
}

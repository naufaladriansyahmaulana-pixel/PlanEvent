<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;

    protected string $clientKey;

    protected bool $isProduction;

    public function __construct()
    {
        $this->serverKey = (string) config('services.midtrans.server_key', env('MIDTRANS_SERVER_KEY', ''));
        $this->clientKey = (string) config('services.midtrans.client_key', env('MIDTRANS_CLIENT_KEY', ''));
        $this->isProduction = (bool) config('services.midtrans.is_production', env('MIDTRANS_IS_PRODUCTION', false));
    }

    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    public function isProduction(): bool
    {
        return $this->isProduction;
    }

    public function getSnapJsUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function getBaseApiUrl(): string
    {
        return $this->isProduction
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    public function getSnapApiUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    /**
     * Create Midtrans Snap Transaction Token.
     *
     * @param  array<string, mixed>  $params
     * @return array{token: string, redirect_url: string, simulated: bool}
     */
    public function createSnapTransaction(array $params): array
    {
        // Check if server key is configured
        if (empty($this->serverKey) || str_starts_with($this->serverKey, 'SB-Mid-server-PlanEventDemoKey')) {
            Log::info('Midtrans demo/test key detected. Generating simulated Snap transaction.', ['order_id' => $params['transaction_details']['order_id'] ?? '']);

            return [
                'token' => 'simulated-snap-token-'.bin2hex(random_bytes(12)),
                'redirect_url' => url('/vip/simulated-payment?order_id='.($params['transaction_details']['order_id'] ?? '')),
                'simulated' => true,
            ];
        }

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->timeout(15)
                ->post($this->getSnapApiUrl(), $params);

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'token' => $data['token'] ?? '',
                    'redirect_url' => $data['redirect_url'] ?? '',
                    'simulated' => false,
                ];
            }

            Log::warning('Midtrans Snap API returned non-success response: '.$response->body());

            // If local or sandbox fails, fallback gracefully to simulated token so user can still test
            if (! $this->isProduction) {
                return [
                    'token' => 'simulated-snap-token-'.bin2hex(random_bytes(12)),
                    'redirect_url' => url('/vip/simulated-payment?order_id='.($params['transaction_details']['order_id'] ?? '')),
                    'simulated' => true,
                ];
            }

            throw new Exception('Midtrans Snap Error: '.($response->json('error_messages')[0] ?? $response->body()));
        } catch (Exception $e) {
            Log::error('Midtrans Exception: '.$e->getMessage());

            if (! $this->isProduction) {
                return [
                    'token' => 'simulated-snap-token-'.bin2hex(random_bytes(12)),
                    'redirect_url' => url('/vip/simulated-payment?order_id='.($params['transaction_details']['order_id'] ?? '')),
                    'simulated' => true,
                ];
            }

            throw $e;
        }
    }

    /**
     * Verify Midtrans Webhook Notification Signature.
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $calculated = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        return hash_equals($calculated, $signatureKey);
    }

    /**
     * Check transaction status directly from Midtrans API.
     *
     * @return array<string, mixed>|null
     */
    public function getTransactionStatus(string $orderId): ?array
    {
        if (empty($this->serverKey) || str_starts_with($this->serverKey, 'SB-Mid-server-PlanEventDemoKey')) {
            return [
                'transaction_status' => 'settlement',
                'order_id' => $orderId,
                'fraud_status' => 'accept',
            ];
        }

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->timeout(10)
                ->get($this->getBaseApiUrl().'/v2/'.$orderId.'/status');

            if ($response->successful()) {
                return $response->json();
            }
        } catch (Exception $e) {
            Log::error('Midtrans getTransactionStatus Error: '.$e->getMessage());
        }

        return null;
    }
}

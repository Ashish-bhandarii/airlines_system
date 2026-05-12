<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KhaltiPaymentService
{
    protected string $publicKey;
    protected string $secretKey;
    protected string $baseUrl;
    protected string $mode;
    protected bool $sandboxMode;

    public function __construct()
    {
        $this->mode = config('payment.gateways.khalti.mode', 'test');
        $config = config("payment.gateways.khalti.{$this->mode}");
        
        $this->publicKey = $config['public_key'];
        $this->secretKey = $config['secret_key'];
        $this->baseUrl = $config['base_url'];
        // Enable sandbox mode for local development when no valid API key is set
        $this->sandboxMode = config('payment.sandbox_mode', true);
    }

    /**
     * Initialize a payment (ePayment API - New Khalti API)
     * 
     * @param array $data
     * @return array
     */
    public function initiate(array $data): array
    {
        // If sandbox mode is enabled, simulate payment redirect
        if ($this->sandboxMode) {
            return $this->simulatePayment($data);
        }

        try {
            $payload = [
                'return_url' => $data['return_url'],
                'website_url' => config('app.url'),
                'amount' => (int) ($data['amount'] * 100), // Convert to paisa
                'purchase_order_id' => $data['purchase_order_id'],
                'purchase_order_name' => $data['purchase_order_name'],
                'customer_info' => [
                    'name' => $data['customer_info']['name'] ?? 'Customer',
                    'email' => $data['customer_info']['email'] ?? '',
                    'phone' => $data['customer_info']['phone'] ?? '9800000000',
                ],
            ];

            $response = Http::withHeaders([
                'Authorization' => 'key ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . 'epayment/initiate/', $payload);

            if ($response->successful()) {
                $responseData = $response->json();
                return [
                    'success' => true,
                    'payment_url' => $responseData['payment_url'] ?? null,
                    'pidx' => $responseData['pidx'] ?? null,
                    'data' => $responseData,
                ];
            }

            Log::error('Khalti initiate failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => $response->json()['detail'] ?? 'Payment initiation failed',
                'errors' => $response->json(),
            ];
        } catch (\Exception $e) {
            Log::error('Khalti initiate exception', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'Payment service error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Simulate payment for sandbox/development mode
     * Returns data to show a simulated payment page
     */
    protected function simulatePayment(array $data): array
    {
        $pidx = 'SANDBOX_' . strtoupper(bin2hex(random_bytes(16)));
        
        // Build callback URL for after successful payment
        $successUrl = $data['return_url'] . '?' . http_build_query([
            'pidx' => $pidx,
            'transaction_id' => 'SANDBOX_TXN_' . time(),
            'tidx' => 'SANDBOX_TIDX_' . time(),
            'amount' => (int) ($data['amount'] * 100),
            'total_amount' => (int) ($data['amount'] * 100),
            'status' => 'Completed',
            'purchase_order_id' => $data['purchase_order_id'],
            'purchase_order_name' => $data['purchase_order_name'],
        ]);

        return [
            'success' => true,
            'sandbox' => true,
            'show_payment_page' => true,
            'gateway' => 'khalti',
            'amount' => $data['amount'],
            'success_url' => $successUrl,
            'pidx' => $pidx,
        ];
    }

    /**
     * Verify/Lookup a payment
     * 
     * @param string $pidx
     * @return array
     */
    public function verify(string $pidx): array
    {
        // If sandbox mode and pidx starts with SANDBOX_, auto-verify
        if ($this->sandboxMode && str_starts_with($pidx, 'SANDBOX_')) {
            return [
                'success' => true,
                'verified' => true,
                'status' => 'Completed',
                'transaction_id' => 'SANDBOX_TXN_' . time(),
                'amount' => 0,
                'sandbox' => true,
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'key ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . 'epayment/lookup/', [
                'pidx' => $pidx,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $isCompleted = ($data['status'] ?? '') === 'Completed';
                
                return [
                    'success' => true,
                    'verified' => $isCompleted,
                    'status' => $data['status'] ?? 'Unknown',
                    'transaction_id' => $data['transaction_id'] ?? null,
                    'amount' => isset($data['total_amount']) ? $data['total_amount'] / 100 : 0, // Convert from paisa
                    'data' => $data,
                ];
            }

            return [
                'success' => false,
                'verified' => false,
                'message' => 'Verification failed',
                'errors' => $response->json(),
            ];
        } catch (\Exception $e) {
            Log::error('Khalti verify exception', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'verified' => false,
                'message' => 'Verification error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get public key for frontend
     */
    public function getPublicKey(): string
    {
        return $this->publicKey;
    }

    /**
     * Check if in test mode
     */
    public function isTestMode(): bool
    {
        return $this->mode === 'test';
    }
}

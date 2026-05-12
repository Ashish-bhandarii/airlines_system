<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Log;

class EsewaPaymentService
{
    protected string $merchantId;
    protected string $secretKey;
    protected string $baseUrl;
    protected string $mode;
    protected bool $sandboxMode;

    public function __construct()
    {
        $this->mode = config('payment.gateways.esewa.mode', 'test');
        $config = config("payment.gateways.esewa.{$this->mode}");
        
        $this->merchantId = $config['merchant_id'];
        $this->secretKey = $config['secret_key'];
        $this->baseUrl = $config['base_url'];
        // Enable sandbox mode for local development
        $this->sandboxMode = config('payment.sandbox_mode', true);
    }

    /**
     * Generate payment form data for eSewa
     * eSewa uses form POST method for payment initiation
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
            $amount = (float) $data['amount'];
            $taxAmount = (float) ($data['tax_amount'] ?? 0);
            $serviceCharge = (float) ($data['service_charge'] ?? 0);
            $deliveryCharge = (float) ($data['delivery_charge'] ?? 0); 
            $totalAmount = $amount + $taxAmount + $serviceCharge + $deliveryCharge;
            
            $transactionUuid = $data['transaction_uuid'];
            
            // Generate signature for eSewa (HMAC SHA256)
            $signatureString = "total_amount={$totalAmount},transaction_uuid={$transactionUuid},product_code={$this->merchantId}";
            $signature = base64_encode(hash_hmac('sha256', $signatureString, $this->secretKey, true));
            
            $formData = [
                'amount' => $amount,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'transaction_uuid' => $transactionUuid,
                'product_code' => $this->merchantId,
                'product_service_charge' => $serviceCharge,
                'product_delivery_charge' => $deliveryCharge,
                'success_url' => $data['success_url'],
                'failure_url' => $data['failure_url'],
                'signed_field_names' => 'total_amount,transaction_uuid,product_code',
                'signature' => $signature,
            ];

            return [
                'success' => true,
                'payment_url' => $this->baseUrl . 'api/epay/main/v2/form',
                'form_data' => $formData,
                'method' => 'POST',
            ];
        } catch (\Exception $e) {
            Log::error('eSewa initiate exception', ['error' => $e->getMessage()]);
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
        $transactionCode = 'SANDBOX_ESEWA_' . strtoupper(bin2hex(random_bytes(8)));
        
        // Build simulated response data
        $responseData = [
            'transaction_code' => $transactionCode,
            'status' => 'COMPLETE',
            'total_amount' => $data['amount'],
            'transaction_uuid' => $data['transaction_uuid'],
            'product_code' => $this->merchantId,
            'signed_field_names' => 'transaction_code,status,total_amount,transaction_uuid,product_code',
        ];
        
        // Generate signature for the simulated response
        $signatureString = "transaction_code={$transactionCode},status=COMPLETE,total_amount={$data['amount']},transaction_uuid={$data['transaction_uuid']},product_code={$this->merchantId}";
        $responseData['signature'] = base64_encode(hash_hmac('sha256', $signatureString, $this->secretKey, true));
        
        // Base64 encode the response
        $encodedData = base64_encode(json_encode($responseData));
        
        // Build callback URL with simula ted success
        $successUrl = $data['success_url'] . '?data=' . urlencode($encodedData);

        return [
            'success' => true,
            'sandbox' => true,
            'show_payment_page' => true,
            'gateway' => 'esewa',
            'amount' => $data['amount'],
            'success_url' => $successUrl,
            'failure_url' => $data['failure_url'],
        ];
    }

    /**
     * Verify payment using the response data from eSewa
     * 
     * @param string $encodedData Base64 encoded response from eSewa
     * @return array
     */
    public function verify(string $encodedData): array
    {
        try {
            // Decode the base64 response
            $decodedData = json_decode(base64_decode($encodedData), true);
            
            if (!$decodedData) {
                return [
                    'success' => false,
                    'verified' => false,
                    'message' => 'Invalid response data',
                ];
            }

            // Verify the signature
            $signedFieldNames = $decodedData['signed_field_names'] ?? '';
            $fields = explode(',', $signedFieldNames);
            
            $signatureString = '';
            foreach ($fields as $field) {
                if (!empty($signatureString)) {
                    $signatureString .= ',';
                }
                $signatureString .= $field . '=' . ($decodedData[$field] ?? '');
            }
            
            $expectedSignature = base64_encode(hash_hmac('sha256', $signatureString, $this->secretKey, true));
            $receivedSignature = $decodedData['signature'] ?? '';
            
            $signatureValid = hash_equals($expectedSignature, $receivedSignature);
            $status = $decodedData['status'] ?? '';
            $isCompleted = strtoupper($status) === 'COMPLETE';

            return [
                'success' => true,
                'verified' => $signatureValid && $isCompleted,
                'signature_valid' => $signatureValid,
                'status' => $status,
                'transaction_code' => $decodedData['transaction_code'] ?? null,
                'transaction_uuid' => $decodedData['transaction_uuid'] ?? null,
                'amount' => isset($decodedData['total_amount']) ? (float) $decodedData['total_amount'] : 0,
                'data' => $decodedData,
            ];
        } catch (\Exception $e) {
            Log::error('eSewa verify exception', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'verified' => false,
                'message' => 'Verification error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get merchant ID for frontend
     */
    public function getMerchantId(): string
    {
        return $this->merchantId;
    }

    /**
     * Check if in test mode
     */
    public function isTestMode(): bool
    {
        return $this->mode === 'test';
    }

    /**
     * Get the payment base URL
     */
    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }
}

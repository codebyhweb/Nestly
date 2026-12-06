<?php

namespace app\services;

use core\Application;

/**
 * HwebPay Payment Gateway Integration Service
 * Handles transaction initialization and verification
 */
class HwebPayService
{
    private string $secretKey;
    private string $publicKey;
    private string $baseUrl = 'https://api.hwebpay.com/api/v1';

    public function __construct()
    {
        // These should be set in the .env file
        $this->secretKey = env('HWEBPAY_SECRET_KEY', ''); 
        $this->publicKey = env('HWEBPAY_PUBLIC_KEY', '');
    }

    /**
     * Initialize a transaction and return the response from HwebPay
     * 
     * @param float $amount The amount in NGN
     * @param string $email Customer email
     * @param string $name Customer name
     * @param string $callbackUrl URL to redirect back to after payment
     * @return array
     */
    public function initialize(float $amount, string $email, string $name, string $callbackUrl): array
    {
        $url = "{$this->baseUrl}/transactions/initialize";
        
        $payload = [
            'amount' => (int)($amount * 100), // Amount in kobo
            'email' => $email,
            'name' => $name,
            'callback_url' => $callbackUrl
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Nestly-App/1.0 (PHP-cURL)');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer {$this->secretKey}",
            "Content-Type: application/json"
        ]);

        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            return ['success' => false, 'message' => "Connection Error: $err"];
        }

        // Log response for debugging
        error_log("HwebPay Response: " . $response);

        $result = json_decode($response, true);
        
        // HwebPay returns status as true/false in the JSON response
        // If message is "Payment initialized", treat as success
        $isSuccess = (isset($result['status']) && $result['status'] === true) || 
                     (isset($result['message']) && strpos($result['message'], 'initialized') !== false);

        if ($isSuccess) {
            $authUrl = $result['authorization_url'] ?? $result['data']['authorization_url'] ?? null;
            if (!$authUrl) {
                return [
                    'success' => false,
                    'message' => 'Payment initialized but no authorization URL found. Response: ' . json_encode($result)
                ];
            }
            return array_merge([
                'success' => true,
                'authorization_url' => $authUrl
            ], $result ?? []);
        }

        return array_merge(['success' => false], $result ?? ['message' => 'Unknown API error']);
    }

    /**
     * Verify a transaction using its reference
     * Note: HwebPay docs didn't explicitly show verify endpoint, 
     * but usually it's /transactions/verify/{reference}
     * 
     * @param string $reference
     * @return array
     */
    public function verify(string $reference): array
    {
        $url = "{$this->baseUrl}/transactions/verify/" . urlencode($reference);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Nestly-App/1.0 (PHP-cURL)');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer {$this->secretKey}",
            "Content-Type: application/json"
        ]);

        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            return ['success' => false, 'message' => "Connection Error: $err"];
        }

        $result = json_decode($response, true);
        
        $isSuccess = (isset($result['status']) && $result['status'] === true) || 
                     (isset($result['message']) && strpos($result['message'], 'successful') !== false);

        if ($isSuccess) {
            return array_merge(['success' => true], $result ?? []);
        }

        return array_merge(['success' => false], $result ?? ['message' => 'Unknown API error']);
    }
}

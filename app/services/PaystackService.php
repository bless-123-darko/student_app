<?php

namespace App\Services;

class PaystackService
{
    private string $secretKey;
    private string $publicKey;
    private string $webhookSecret;
    private string $baseUrl = 'https://api.paystack.co';

    public function __construct()
    {
        $config              = require BASE_PATH . '/config/app.php';
        $this->secretKey     = $config['paystack']['secret_key'];
        $this->publicKey     = $config['paystack']['public_key'];
        $this->webhookSecret = $config['paystack']['webhook_secret'];
    }

    public function initializeTransaction(string $email, int $amountKobo, string $reference, array $metadata = []): array
    {
        $response = $this->post('/transaction/initialize', [
            'email'     => $email,
            'amount'    => $amountKobo,
            'reference' => $reference,
            'metadata'  => $metadata,
            'callback_url' => \App\Helpers\Helper::baseUrl('payment/callback/paystack'),
        ]);
        return $response;
    }

    public function verifyTransaction(string $reference): array
    {
        return $this->get("/transaction/verify/{$reference}");
    }

    public function verifyWebhook(string $payload, string $signature): bool
    {
        $expected = hash_hmac('sha512', $payload, $this->webhookSecret);
        return hash_equals($expected, $signature);
    }

    private function post(string $endpoint, array $data): array
    {
        $ch = curl_init($this->baseUrl . $endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->secretKey,
                'Content-Type: application/json',
            ],
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true) ?? ['status' => false, 'message' => 'Request failed'];
    }

    private function get(string $endpoint): array
    {
        $ch = curl_init($this->baseUrl . $endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->secretKey,
            ],
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true) ?? ['status' => false, 'message' => 'Request failed'];
    }
}

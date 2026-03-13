<?php

namespace App\Services;

class StripeService
{
    private string $secretKey;
    private string $publicKey;
    private string $webhookSecret;
    private string $baseUrl = 'https://api.stripe.com/v1';

    public function __construct()
    {
        $config              = require BASE_PATH . '/config/app.php';
        $this->secretKey     = $config['stripe']['secret_key'];
        $this->publicKey     = $config['stripe']['public_key'];
        $this->webhookSecret = $config['stripe']['webhook_secret'];
    }

    public function createPaymentIntent(int $amountCents, string $currency = 'usd', array $metadata = []): array
    {
        return $this->post('/payment_intents', [
            'amount'   => $amountCents,
            'currency' => $currency,
            'metadata' => $metadata,
            'automatic_payment_methods' => ['enabled' => 'true'],
        ]);
    }

    public function retrievePaymentIntent(string $id): array
    {
        return $this->get("/payment_intents/{$id}");
    }

    public function verifyWebhook(string $payload, string $sigHeader): array|false
    {
        $parts     = [];
        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $sigHeader) as $item) {
            [$key, $value] = explode('=', $item, 2);
            if ($key === 't') $timestamp = $value;
            if ($key === 'v1') $signatures[] = $value;
        }

        if (!$timestamp) return false;

        $signed  = "{$timestamp}.{$payload}";
        $expected = hash_hmac('sha256', $signed, $this->webhookSecret);

        foreach ($signatures as $sig) {
            if (hash_equals($expected, $sig)) {
                return json_decode($payload, true);
            }
        }
        return false;
    }

    private function post(string $endpoint, array $data): array
    {
        $ch = curl_init($this->baseUrl . $endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD        => $this->secretKey . ':',
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true) ?? [];
    }

    private function get(string $endpoint): array
    {
        $ch = curl_init($this->baseUrl . $endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD        => $this->secretKey . ':',
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true) ?? [];
    }

    public function getPublicKey(): string
    {
        return $this->publicKey;
    }
}

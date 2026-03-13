<?php

namespace App\Services;

class JwtService
{
    private string $secret;
    private string $algorithm;
    private int    $expiry;

    public function __construct()
    {
        $config          = require BASE_PATH . '/config/app.php';
        $this->secret    = $config['jwt']['secret'];
        $this->algorithm = $config['jwt']['algorithm'];
        $this->expiry    = $config['jwt']['expiry'];
    }

    public function generate(array $payload): string
    {
        $header  = $this->base64UrlEncode(json_encode(['alg' => $this->algorithm, 'typ' => 'JWT']));
        $payload['iat'] = time();
        $payload['exp'] = time() + $this->expiry;
        $body    = $this->base64UrlEncode(json_encode($payload));
        $sig     = $this->base64UrlEncode(hash_hmac('sha256', "{$header}.{$body}", $this->secret, true));
        return "{$header}.{$body}.{$sig}";
    }

    public function verify(string $token): array|false
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return false;

        [$header, $body, $sig] = $parts;
        $expectedSig = $this->base64UrlEncode(hash_hmac('sha256', "{$header}.{$body}", $this->secret, true));

        if (!hash_equals($expectedSig, $sig)) return false;

        $payload = json_decode($this->base64UrlDecode($body), true);
        if (!$payload || $payload['exp'] < time()) return false;

        return $payload;
    }

    public function fromRequest(): array|false
    {
        $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (str_starts_with($auth, 'Bearer ')) {
            return $this->verify(substr($auth, 7));
        }
        return false;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string
    {
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', 3 - (3 + strlen($data)) % 4));
    }
}

<?php

namespace App\Middleware;

use App\Helpers\Helper;

class CsrfMiddleware
{
    public function handle(array $params = []): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method === 'GET' || $method === 'HEAD' || $method === 'OPTIONS') return;

        // 1. Standard form post
        $token = $_POST['_token'] ?? '';

        // 2. Axios / fetch header (X-CSRF-TOKEN)
        if (empty($token)) {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        }

        // 3. JSON body — Axios sends data as JSON, not form-encoded
        if (empty($token)) {
            $raw  = file_get_contents('php://input');
            $json = json_decode($raw, true);
            $token = $json['_token'] ?? '';
        }

        if (!Helper::verifyCsrfToken($token)) {
            if (Helper::isAjax()) {
                Helper::jsonResponse(['error' => 'CSRF token mismatch. Please refresh the page.'], 419);
            }
            http_response_code(419);
            die('CSRF token mismatch. <a href="javascript:history.back()">Go back</a>');
        }
    }
}

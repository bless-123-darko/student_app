<?php

namespace App\Middleware;

use App\Helpers\Helper;

class AuthMiddleware
{
    public function handle(array $params = []): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (empty($_SESSION['user'])) {
            if (Helper::isAjax()) {
                Helper::jsonResponse(['error' => 'Unauthenticated. Please log in.'], 401);
            }
            $_SESSION['intended'] = $_SERVER['REQUEST_URI'];
            Helper::redirect(Helper::baseUrl('login'));
        }
    }
}

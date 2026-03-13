<?php

namespace App\Middleware;

use App\Helpers\Helper;

class RoleMiddleware
{
    private array $allowedRoles;

    public function __construct(array $roles = [])
    {
        $this->allowedRoles = $roles;
    }

    public static function for(string ...$roles): self
    {
        return new self($roles);
    }

    public function handle(array $params = []): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            Helper::redirect(Helper::baseUrl('login'));
        }

        if (!empty($this->allowedRoles) && !in_array($user['role'], $this->allowedRoles)) {
            if (Helper::isAjax()) {
                Helper::jsonResponse(['error' => 'Forbidden. Insufficient permissions.'], 403);
            }
            http_response_code(403);
            require BASE_PATH . '/app/views/errors/403.php';
            exit;
        }
    }
}

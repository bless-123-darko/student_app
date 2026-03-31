<?php

namespace App\Core;

use App\Helpers\Helper;

abstract class Controller
{
    protected array $data = [];

    protected function view(string $view, array $data = [], ?string $layout = 'main'): void
    {
        $this->data = array_merge($this->data, $data);
        extract($this->data);

        $viewFile = BASE_PATH . '/app/views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo "View [{$view}] not found.";
            return;
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = BASE_PATH . '/app/views/layouts/' . $layout . '.php';
            if (file_exists($layoutFile)) {
                require $layoutFile;
                return;
            }
        }
        echo $content;
    }

    protected function json(mixed $data, int $code = 200): never
    {
        Helper::jsonResponse($data, $code);
    }

    protected function redirect(string $url): never
    {
        header("Location: {$url}");
        exit;
    }

    protected function back(): never
    {
        $this->redirect($_SERVER['HTTP_REFERER'] ?? Helper::baseUrl());
    }

    protected function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function post(string $key, mixed $default = null): mixed
    {
        // Check $_POST first (form submissions), then JSON body (Axios)
        if (isset($_POST[$key])) return $_POST[$key];
        $json = $this->jsonBody();
        return $json[$key] ?? $default;
    }

    private ?array $jsonBodyCache = null;
    protected function jsonBody(): array
    {
        if ($this->jsonBodyCache === null) {
            $raw = file_get_contents('php://input');
            $this->jsonBodyCache = (array) (json_decode($raw, true) ?? []);
        }
        return $this->jsonBodyCache;
    }

    protected function get(string $key, mixed $default = null): mixed
    {
        return $_GET[$key] ?? $default;
    }

    protected function validate(array $data, array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $rule) {
            $parts = explode('|', $rule);
            foreach ($parts as $part) {
                if ($part === 'required' && empty($data[$field])) {
                    $errors[$field] = ucfirst($field) . ' is required.';
                    break;
                }
                if (str_starts_with($part, 'min:')) {
                    $min = (int) explode(':', $part)[1];
                    if (isset($data[$field]) && strlen($data[$field]) < $min) {
                        $errors[$field] = ucfirst($field) . " must be at least {$min} characters.";
                    }
                }
                if (str_starts_with($part, 'max:')) {
                    $max = (int) explode(':', $part)[1];
                    if (isset($data[$field]) && strlen($data[$field]) > $max) {
                        $errors[$field] = ucfirst($field) . " must not exceed {$max} characters.";
                    }
                }
                if ($part === 'email' && isset($data[$field]) && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = 'Invalid email address.';
                }
                if ($part === 'numeric' && isset($data[$field]) && !is_numeric($data[$field])) {
                    $errors[$field] = ucfirst($field) . ' must be a number.';
                }
            }
        }
        return $errors;
    }

    protected function setFlash(string $type, string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function getFlash(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    protected function auth(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return $_SESSION['user'] ?? null;
    }

    protected function isLoggedIn(): bool
    {
        return $this->auth() !== null;
    }

    protected function requireAuth(): void
    {
        if (!$this->isLoggedIn()) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && !empty($_SERVER['REQUEST_URI'])) {
                $_SESSION['intended'] = $_SERVER['REQUEST_URI'];
            }
            $this->setFlash('error', 'Please log in to continue.');
            $this->redirect(Helper::baseUrl('login'));
        }
    }

    protected function requireRole(string ...$roles): void
    {
        $this->requireAuth();
        $user = $this->auth();
        if (!in_array($user['role'], $roles)) {
            http_response_code(403);
            $this->view('errors.403');
            exit;
        }
    }
}

<?php

namespace App\Helpers;

class Helper
{
    public static function sanitize(string $input): string
    {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }

    public static function sanitizeAll(array $data): array
    {
        return array_map([self::class, 'sanitize'], $data);
    }

    public static function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    public static function baseUrl(string $path = ''): string
    {
        $config = require BASE_PATH . '/config/app.php';
        return rtrim($config['url'], '/') . '/' . ltrim($path, '/');
    }

    public static function uploadFile(array $file, string $type = 'image'): string|false
    {
        $config  = require BASE_PATH . '/config/app.php';
        $allowed = $type === 'image' ? $config['upload']['allowed_images'] : $config['upload']['allowed_docs'];
        $dest    = $type === 'image' ? $config['upload']['products_path']  : $config['upload']['documents_path'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }
        if ($file['size'] > $config['upload']['max_size']) {
            return false;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            return false;
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dest . $filename)) {
            return false;
        }

        return $filename;
    }

    public static function uploadMultiple(array $files, string $type = 'image'): array
    {
        $uploaded = [];
        $count    = count($files['name']);
        for ($i = 0; $i < $count; $i++) {
            $file = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];
            $result = self::uploadFile($file, $type);
            if ($result) {
                $uploaded[] = $result;
            }
        }
        return $uploaded;
    }

    public static function formatCurrency(float $amount, string $currency = 'GH₵'): string
    {
        return $currency . number_format($amount, 2);
    }

    public static function timeAgo(\DateTime|string $datetime): string
    {
        $time = is_string($datetime) ? new \DateTime($datetime) : $datetime;
        $diff = (new \DateTime())->getTimestamp() - $time->getTimestamp();

        if ($diff < 60)      return 'just now';
        if ($diff < 3600)    return floor($diff / 60) . 'm ago';
        if ($diff < 86400)   return floor($diff / 3600) . 'h ago';
        if ($diff < 604800)  return floor($diff / 86400) . 'd ago';
        return $time->format('M j, Y');
    }

    public static function paginate(int $total, int $perPage, int $current): array
    {
        $pages = (int) ceil($total / $perPage);
        return [
            'total'       => $total,
            'per_page'    => $perPage,
            'current'     => $current,
            'pages'       => $pages,
            'offset'      => ($current - 1) * $perPage,
            'has_prev'    => $current > 1,
            'has_next'    => $current < $pages,
            'prev'        => max(1, $current - 1),
            'next'        => min($pages, $current + 1),
        ];
    }

    public static function generateCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Reuse existing token for the lifetime of the session (regenerate only when explicitly rotated)
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function rotateCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrfToken(string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return !empty($_SESSION['csrf_token'])
            && !empty($token)
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function jsonResponse(mixed $data, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public static function isAjax(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    public static function truncate(string $text, int $length = 100): string
    {
        return mb_strlen($text) > $length
            ? mb_substr($text, 0, $length) . '...'
            : $text;
    }

    public static function generateOrderRef(): string
    {
        return 'UM-' . strtoupper(bin2hex(random_bytes(6)));
    }
}

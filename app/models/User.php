<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): array|false
    {
        return $this->findBy('email', $email);
    }

    public function createUser(array $data): int
    {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        return $this->create($data);
    }

    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public function getPendingSellers(): array
    {
        return $this->query(
            "SELECT * FROM users WHERE role = 'seller' AND verification_status = 'pending' ORDER BY created_at DESC"
        );
    }

    /** @return array All users with role = seller (for admin messaging). */
    public function getAllSellers(int $limit = 0, int $offset = 0): array
    {
        $sql = "SELECT id, name, email, role, verification_status, created_at
                FROM users WHERE role = 'seller' ORDER BY name ASC";
        if ($limit > 0) {
            $sql .= " LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
        }
        return $this->query($sql);
    }

    public function getAllUsers(int $limit = 20, int $offset = 0): array
    {
        return $this->query(
            "SELECT u.*, un.name AS university_name FROM users u 
             LEFT JOIN universities un ON u.university_id = un.id 
             ORDER BY u.created_at DESC LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    public function getStats(): array
    {
        return $this->queryOne(
            "SELECT 
                COUNT(*) AS total,
                SUM(role = 'seller') AS sellers,
                SUM(role = 'buyer') AS buyers,
                SUM(verification_status = 'pending' AND role = 'seller') AS pending_sellers
             FROM users"
        );
    }

    public function checkRateLimit(string $ip, string $email): int
    {
        $config  = require BASE_PATH . '/config/app.php';
        $window  = $config['rate_limit']['window_seconds'];
        $stmt    = $this->db->prepare(
            "SELECT COUNT(*) FROM login_attempts WHERE ip_address = ? AND email = ? AND attempted_at > DATE_SUB(NOW(), INTERVAL ? SECOND)"
        );
        $stmt->execute([$ip, $email, $window]);
        return (int) $stmt->fetchColumn();
    }

    public function recordLoginAttempt(string $ip, string $email): void
    {
        $this->db->prepare("INSERT INTO login_attempts (ip_address, email) VALUES (?, ?)")->execute([$ip, $email]);
    }

    public function clearLoginAttempts(string $ip, string $email): void
    {
        $this->db->prepare("DELETE FROM login_attempts WHERE ip_address = ? AND email = ?")->execute([$ip, $email]);
    }
}

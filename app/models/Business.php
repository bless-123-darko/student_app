<?php

namespace App\Models;

use App\Core\Model;

class Business extends Model
{
    protected string $table = 'businesses';

    public function getWithOwner(int $id): array|false
    {
        return $this->queryOne(
            "SELECT b.*, u.name AS owner_name, u.email AS owner_email, u.phone AS owner_phone
             FROM businesses b
             JOIN users u ON b.user_id = u.id
             WHERE b.id = ?",
            [$id]
        );
    }

    public function getApproved(int $limit = 12, int $offset = 0, string $category = ''): array
    {
        $params = [1];
        $sql = "SELECT b.*, u.name AS owner_name,
                    (SELECT COUNT(*) FROM products p WHERE p.business_id = b.id AND p.is_active = 1) AS product_count
                FROM businesses b
                JOIN users u ON b.user_id = u.id
                WHERE b.approved = ?";
        if ($category) {
            $sql .= " AND b.category = ?";
            $params[] = $category;
        }
        $sql .= " ORDER BY b.is_featured DESC, b.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        return $this->query($sql, $params);
    }

    public function getByUser(int $userId): array|false
    {
        return $this->queryOne(
            "SELECT b.*, 
                (SELECT COUNT(*) FROM products p WHERE p.business_id = b.id) AS product_count,
                (SELECT COUNT(*) FROM orders o 
                 JOIN order_items oi ON o.id = oi.order_id
                 JOIN products p ON oi.product_id = p.id
                 WHERE p.business_id = b.id) AS order_count
             FROM businesses b WHERE b.user_id = ?",
            [$userId]
        );
    }

    public function getCategories(): array
    {
        return $this->query("SELECT DISTINCT category FROM businesses WHERE approved = 1 AND category IS NOT NULL ORDER BY category");
    }

    public function countApproved(): int
    {
        return $this->count('approved = 1');
    }
}

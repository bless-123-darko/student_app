<?php

namespace App\Models;

use App\Core\Model;

class Product extends Model
{
    protected string $table = 'products';

    public function getWithBusiness(int $id): array|false
    {
        $product = $this->queryOne(
            "SELECT p.*, b.business_name, b.user_id AS seller_id, b.logo AS business_logo,
                    u.name AS seller_name,
                    COALESCE(AVG(r.rating), 0) AS avg_rating,
                    COUNT(r.id) AS review_count
             FROM products p
             JOIN businesses b ON p.business_id = b.id
             JOIN users u ON b.user_id = u.id
             LEFT JOIN reviews r ON p.id = r.product_id
             WHERE p.id = ? AND p.is_active = 1
             GROUP BY p.id",
            [$id]
        );
        if ($product) {
            $product['images'] = json_decode($product['images'] ?? '[]', true);
        }
        return $product;
    }

    public function getListing(int $limit = 12, int $offset = 0, array $filters = []): array
    {
        $params = [1, 1];
        $sql = "SELECT p.*, b.business_name, b.logo AS business_logo,
                    COALESCE(AVG(r.rating), 0) AS avg_rating,
                    COUNT(r.id) AS review_count
                FROM products p
                JOIN businesses b ON p.business_id = b.id AND b.approved = ?
                LEFT JOIN reviews r ON p.id = r.product_id
                WHERE p.is_active = ?";

        if (!empty($filters['category'])) {
            $sql .= " AND p.category = ?";
            $params[] = $filters['category'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND MATCH(p.title, p.description) AGAINST(? IN BOOLEAN MODE)";
            $params[] = $filters['search'] . '*';
        }
        if (!empty($filters['business_id'])) {
            $sql .= " AND p.business_id = ?";
            $params[] = $filters['business_id'];
        }
        if (!empty($filters['min_price'])) {
            $sql .= " AND p.price >= ?";
            $params[] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND p.price <= ?";
            $params[] = $filters['max_price'];
        }

        $sql .= " GROUP BY p.id ORDER BY p.is_featured DESC, p.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $products = $this->query($sql, $params);
        return array_map(function ($p) {
            $p['images'] = json_decode($p['images'] ?? '[]', true);
            return $p;
        }, $products);
    }

    public function countListing(array $filters = []): int
    {
        $params = [1, 1];
        $sql = "SELECT COUNT(DISTINCT p.id) FROM products p
                JOIN businesses b ON p.business_id = b.id AND b.approved = ?
                WHERE p.is_active = ?";

        if (!empty($filters['category'])) {
            $sql .= " AND p.category = ?";
            $params[] = $filters['category'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND MATCH(p.title, p.description) AGAINST(? IN BOOLEAN MODE)";
            $params[] = $filters['search'] . '*';
        }
        if (!empty($filters['business_id'])) {
            $sql .= " AND p.business_id = ?";
            $params[] = $filters['business_id'];
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getCategories(): array
    {
        return $this->query(
            "SELECT category, COUNT(*) AS total
             FROM products
             WHERE is_active = 1 AND category IS NOT NULL
             GROUP BY category
             ORDER BY category"
        );
    }

    public function decrementStock(int $id, int $qty): bool
    {
        return $this->execute(
            "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?",
            [$qty, $id, $qty]
        );
    }

    public function incrementStock(int $id, int $qty): bool
    {
        return $this->execute("UPDATE products SET stock = stock + ? WHERE id = ?", [$qty, $id]);
    }

    public function incrementViews(int $id): void
    {
        $this->execute("UPDATE products SET views = views + 1 WHERE id = ?", [$id]);
    }

    public function create(array $data): int
    {
        if (isset($data['images']) && is_array($data['images'])) {
            $data['images'] = json_encode($data['images']);
        }
        return parent::create($data);
    }

    public function update(int $id, array $data): bool
    {
        if (isset($data['images']) && is_array($data['images'])) {
            $data['images'] = json_encode($data['images']);
        }
        return parent::update($id, $data);
    }
}

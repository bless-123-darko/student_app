<?php

namespace App\Models;

use App\Core\Model;

class Review extends Model
{
    protected string $table = 'reviews';

    public function getForProduct(int $productId): array
    {
        return $this->query(
            "SELECT r.*, u.name AS buyer_name, u.avatar
             FROM reviews r
             JOIN users u ON r.buyer_id = u.id
             WHERE r.product_id = ?
             ORDER BY r.created_at DESC",
            [$productId]
        );
    }

    public function hasReviewed(int $buyerId, int $orderId, int $productId): bool
    {
        $result = $this->queryOne(
            "SELECT id FROM reviews WHERE buyer_id = ? AND order_id = ? AND product_id = ?",
            [$buyerId, $orderId, $productId]
        );
        return $result !== false;
    }

    public function getAverageRating(int $productId): float
    {
        $stmt = $this->db->prepare("SELECT AVG(rating) FROM reviews WHERE product_id = ?");
        $stmt->execute([$productId]);
        return round((float) $stmt->fetchColumn(), 1);
    }
}

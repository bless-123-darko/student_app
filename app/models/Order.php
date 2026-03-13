<?php

namespace App\Models;

use App\Core\Model;

class Order extends Model
{
    protected string $table = 'orders';

    public function getDetailed(int $id): array|false
    {
        return $this->queryOne(
            "SELECT o.*,
                b.name AS buyer_name, b.email AS buyer_email, b.phone AS buyer_phone,
                s.name AS seller_name, s.email AS seller_email,
                p.transaction_reference, p.payment_provider, p.status AS payment_status
             FROM orders o
             JOIN users b ON o.buyer_id = b.id
             JOIN users s ON o.seller_id = s.id
             LEFT JOIN payments p ON o.id = p.order_id
             WHERE o.id = ?",
            [$id]
        );
    }

    public function getItems(int $orderId): array
    {
        return $this->query(
            "SELECT oi.*, pr.title, pr.images, pr.category,
                    bus.business_name
             FROM order_items oi
             JOIN products pr ON oi.product_id = pr.id
             JOIN businesses bus ON pr.business_id = bus.id
             WHERE oi.order_id = ?",
            [$orderId]
        );
    }

    public function getForBuyer(int $buyerId, int $limit = 20, int $offset = 0): array
    {
        return $this->query(
            "SELECT o.*, s.name AS seller_name,
                    (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
             FROM orders o
             JOIN users s ON o.seller_id = s.id
             WHERE o.buyer_id = ?
             ORDER BY o.created_at DESC LIMIT ? OFFSET ?",
            [$buyerId, $limit, $offset]
        );
    }

    public function getForSeller(int $sellerId, int $limit = 20, int $offset = 0): array
    {
        return $this->query(
            "SELECT o.*, u.name AS buyer_name, u.email AS buyer_email,
                    (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
             FROM orders o
             JOIN users u ON o.buyer_id = u.id
             WHERE o.seller_id = ?
             ORDER BY o.created_at DESC LIMIT ? OFFSET ?",
            [$sellerId, $limit, $offset]
        );
    }

    public function getAllAdmin(int $limit = 20, int $offset = 0, string $status = ''): array
    {
        $params = [];
        $sql = "SELECT o.*, b.name AS buyer_name, s.name AS seller_name
                FROM orders o
                JOIN users b ON o.buyer_id = b.id
                JOIN users s ON o.seller_id = s.id";
        if ($status) {
            $sql .= " WHERE o.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY o.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        return $this->query($sql, $params);
    }

    public function addItems(int $orderId, array $items): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)"
        );
        foreach ($items as $item) {
            $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
        }
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->update($id, ['status' => $status]);
    }

    public function updateEscrow(int $id, string $escrowStatus): bool
    {
        return $this->update($id, ['escrow_status' => $escrowStatus]);
    }

    public function getRevenueStats(): array
    {
        return $this->queryOne(
            "SELECT 
                COUNT(*) AS total_orders,
                SUM(CASE WHEN status NOT IN ('cancelled','refunded') THEN total_amount ELSE 0 END) AS total_revenue,
                SUM(CASE WHEN status NOT IN ('cancelled','refunded') THEN commission ELSE 0 END) AS total_commission,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_orders,
                SUM(CASE WHEN status = 'disputed' THEN 1 ELSE 0 END) AS disputed_orders,
                SUM(CASE WHEN escrow_status = 'held' THEN total_amount ELSE 0 END) AS held_escrow
             FROM orders"
        );
    }
}

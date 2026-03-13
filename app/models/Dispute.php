<?php

namespace App\Models;

use App\Core\Model;

class Dispute extends Model
{
    protected string $table = 'disputes';

    public function getDetailed(int $id): array|false
    {
        return $this->queryOne(
            "SELECT d.*, o.total_amount, o.status AS order_status, o.escrow_status,
                    o.buyer_id, o.seller_id,
                    u.name AS raised_by_name, u.email AS raised_by_email,
                    buyer.name AS buyer_name, seller.name AS seller_name,
                    resolver.name AS resolved_by_name
             FROM disputes d
             JOIN orders o ON d.order_id = o.id
             JOIN users u ON d.raised_by = u.id
             JOIN users buyer ON o.buyer_id = buyer.id
             JOIN users seller ON o.seller_id = seller.id
             LEFT JOIN users resolver ON d.resolved_by = resolver.id
             WHERE d.id = ?",
            [$id]
        );
    }

    public function getAll(string $status = '', int $limit = 20, int $offset = 0): array
    {
        $params = [];
        $sql = "SELECT d.*, u.name AS raised_by_name, o.total_amount,
                       buyer.name AS buyer_name, seller.name AS seller_name
                FROM disputes d
                JOIN orders o ON d.order_id = o.id
                JOIN users u ON d.raised_by = u.id
                JOIN users buyer ON o.buyer_id = buyer.id
                JOIN users seller ON o.seller_id = seller.id";
        if ($status) {
            $sql .= " WHERE d.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY d.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        return $this->query($sql, $params);
    }

    public function resolve(int $id, string $status, string $note, int $resolvedBy): bool
    {
        return $this->update($id, [
            'status'          => $status,
            'resolution_note' => $note,
            'resolved_by'     => $resolvedBy,
        ]);
    }
}

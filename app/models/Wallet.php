<?php

namespace App\Models;

use App\Core\Model;

class Wallet extends Model
{
    protected string $table = 'wallets';

    public function getByUser(int $userId): array|false
    {
        return $this->findBy('user_id', $userId);
    }

    public function ensureExists(int $userId): array
    {
        $wallet = $this->getByUser($userId);
        if (!$wallet) {
            $id     = $this->create(['user_id' => $userId]);
            $wallet = $this->find($id);
        }
        return $wallet;
    }

    public function credit(int $userId, float $amount, ?int $orderId, string $description): void
    {
        $wallet = $this->ensureExists($userId);
        $this->execute(
            "UPDATE wallets SET balance = balance + ?, total_earned = total_earned + ? WHERE user_id = ?",
            [$amount, $amount, $userId]
        );
        $this->logTransaction($wallet['id'], $orderId, 'credit', $amount, $description);
    }

    public function debit(int $userId, float $amount, ?int $orderId, string $description): void
    {
        $wallet = $this->ensureExists($userId);
        $this->execute(
            "UPDATE wallets SET balance = balance - ? WHERE user_id = ? AND balance >= ?",
            [$amount, $userId, $amount]
        );
        $this->logTransaction($wallet['id'], $orderId, 'debit', $amount, $description);
    }

    public function hold(int $userId, float $amount, int $orderId): void
    {
        $wallet = $this->ensureExists($userId);
        $this->execute(
            "UPDATE wallets SET pending_balance = pending_balance + ? WHERE user_id = ?",
            [$amount, $userId]
        );
        $this->logTransaction($wallet['id'], $orderId, 'hold', $amount, "Escrow hold for order #{$orderId}");
    }

    public function release(int $userId, float $amount, int $orderId): void
    {
        $wallet = $this->ensureExists($userId);
        $this->execute(
            "UPDATE wallets SET balance = balance + ?, pending_balance = pending_balance - ? WHERE user_id = ?",
            [$amount, $amount, $userId]
        );
        $this->logTransaction($wallet['id'], $orderId, 'release', $amount, "Escrow released for order #{$orderId}");
    }

    private function logTransaction(int $walletId, ?int $orderId, string $type, float $amount, string $desc): void
    {
        $this->db->prepare(
            "INSERT INTO wallet_transactions (wallet_id, order_id, type, amount, description) VALUES (?,?,?,?,?)"
        )->execute([$walletId, $orderId, $type, $amount, $desc]);
    }

    public function getTransactions(int $userId, int $limit = 20): array
    {
        return $this->query(
            "SELECT wt.* FROM wallet_transactions wt
             JOIN wallets w ON wt.wallet_id = w.id
             WHERE w.user_id = ?
             ORDER BY wt.created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }
}

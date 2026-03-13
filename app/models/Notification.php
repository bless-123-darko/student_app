<?php

namespace App\Models;

use App\Core\Model;

class Notification extends Model
{
    protected string $table = 'notifications';

    public function send(int $userId, string $type, string $title, string $message, array $data = []): void
    {
        $this->create([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'data'    => json_encode($data),
        ]);
    }

    public function getForUser(int $userId, int $limit = 15): array
    {
        return $this->query(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    public function countUnread(int $userId): int
    {
        return $this->count('user_id = ? AND is_read = 0', [$userId]);
    }

    public function markAllRead(int $userId): void
    {
        $this->execute("UPDATE notifications SET is_read = 1 WHERE user_id = ?", [$userId]);
    }
}

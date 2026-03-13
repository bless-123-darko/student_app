<?php

namespace App\Models;

use App\Core\Model;

class Chat extends Model
{
    protected string $table = 'chats';

    public function getConversation(int $userId1, int $userId2, int $limit = 50): array
    {
        return $this->query(
            "SELECT c.*, u.name AS sender_name, u.avatar AS sender_avatar
             FROM chats c
             JOIN users u ON c.sender_id = u.id
             WHERE (c.sender_id = ? AND c.receiver_id = ?)
                OR (c.sender_id = ? AND c.receiver_id = ?)
             ORDER BY c.timestamp ASC LIMIT ?",
            [$userId1, $userId2, $userId2, $userId1, $limit]
        );
    }

    public function getInboxThreads(int $userId): array
    {
        return $this->query(
            "SELECT DISTINCT
                CASE WHEN c.sender_id = ? THEN c.receiver_id ELSE c.sender_id END AS other_user_id,
                u.name AS other_user_name, u.avatar AS other_user_avatar,
                (SELECT message FROM chats c2 
                 WHERE (c2.sender_id = ? AND c2.receiver_id = u.id) OR (c2.sender_id = u.id AND c2.receiver_id = ?)
                 ORDER BY c2.timestamp DESC LIMIT 1) AS last_message,
                (SELECT timestamp FROM chats c3 
                 WHERE (c3.sender_id = ? AND c3.receiver_id = u.id) OR (c3.sender_id = u.id AND c3.receiver_id = ?)
                 ORDER BY c3.timestamp DESC LIMIT 1) AS last_at,
                (SELECT COUNT(*) FROM chats c4 
                 WHERE c4.sender_id = u.id AND c4.receiver_id = ? AND c4.is_read = 0) AS unread_count
             FROM chats c
             JOIN users u ON u.id = CASE WHEN c.sender_id = ? THEN c.receiver_id ELSE c.sender_id END
             WHERE c.sender_id = ? OR c.receiver_id = ?
             ORDER BY last_at DESC",
            [$userId, $userId, $userId, $userId, $userId, $userId, $userId, $userId, $userId]
        );
    }

    public function markRead(int $senderId, int $receiverId): void
    {
        $this->execute(
            "UPDATE chats SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?",
            [$senderId, $receiverId]
        );
    }

    public function getNewMessages(int $userId1, int $userId2, int $afterId): array
    {
        return $this->query(
            "SELECT c.*, u.name AS sender_name, u.avatar AS sender_avatar
             FROM chats c
             JOIN users u ON c.sender_id = u.id
             WHERE ((c.sender_id = ? AND c.receiver_id = ?) OR (c.sender_id = ? AND c.receiver_id = ?))
               AND c.id > ?
             ORDER BY c.timestamp ASC",
            [$userId1, $userId2, $userId2, $userId1, $afterId]
        );
    }
}

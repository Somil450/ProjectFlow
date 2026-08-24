<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

class Notification extends Model
{
    protected string $table = 'notifications';

    public function getForUser(int $userId, int $limit = 20): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM notifications WHERE user_id = ?
             ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    public function getUnreadCount(int $userId): int
    {
        $row = $this->db->fetchOne(
            "SELECT COUNT(*) AS cnt FROM notifications WHERE user_id = ? AND is_read = 0",
            [$userId]
        );
        return (int)($row['cnt'] ?? 0);
    }

    public function markRead(int $id, int $userId): void
    {
        $this->db->execute(
            "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?",
            [$id, $userId]
        );
    }

    public function markAllRead(int $userId): void
    {
        $this->db->execute(
            "UPDATE notifications SET is_read = 1 WHERE user_id = ?",
            [$userId]
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            "INSERT INTO notifications (user_id, type, title, message, link, is_read, created_at)
             VALUES (?,?,?,?,?,0,NOW())",
            [$data['user_id'], $data['type'], $data['title'], $data['message'], $data['link'] ?? '']
        );
    }
}

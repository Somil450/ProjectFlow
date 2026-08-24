<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

class Comment extends Model
{
    protected string $table = 'comments';

    public function getForTask(int $taskId): array
    {
        return $this->db->fetchAll(
            "SELECT c.*, u.name AS user_name, u.avatar AS user_avatar, u.job_title AS user_title
             FROM comments c
             JOIN users u ON u.id = c.user_id
             WHERE c.task_id = ?
             ORDER BY c.created_at ASC",
            [$taskId]
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            "INSERT INTO comments (task_id, user_id, content, created_at, updated_at) VALUES (?,?,?,NOW(),NOW())",
            [$data['task_id'], $data['user_id'], $data['content']]
        );
    }

    public function update(int $id, string $content): int
    {
        return $this->db->execute(
            "UPDATE comments SET content = ?, updated_at = NOW() WHERE id = ?",
            [$content, $id]
        );
    }
}

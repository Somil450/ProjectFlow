<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

class Attachment extends Model
{
    protected string $table = 'attachments';

    public function getForTask(int $taskId): array
    {
        return $this->db->fetchAll(
            "SELECT a.*, u.name AS uploader_name FROM attachments a
             JOIN users u ON u.id = a.user_id
             WHERE a.task_id = ? ORDER BY a.created_at DESC",
            [$taskId]
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            "INSERT INTO attachments (task_id, user_id, filename, original_name, file_size, mime_type, created_at)
             VALUES (?,?,?,?,?,?,NOW())",
            [$data['task_id'], $data['user_id'], $data['filename'],
             $data['original_name'], $data['file_size'], $data['mime_type']]
        );
    }
}

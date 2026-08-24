<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

class Activity extends Model
{
    protected string $table = 'activities';

    public function getForProject(int $projectId, int $limit = 30): array
    {
        return $this->db->fetchAll(
            "SELECT a.*, u.name AS user_name, u.avatar AS user_avatar
             FROM activities a JOIN users u ON u.id = a.user_id
             WHERE a.project_id = ?
             ORDER BY a.created_at DESC LIMIT ?",
            [$projectId, $limit]
        );
    }

    public function getForTask(int $taskId, int $limit = 30): array
    {
        return $this->db->fetchAll(
            "SELECT a.*, u.name AS user_name, u.avatar AS user_avatar
             FROM activities a JOIN users u ON u.id = a.user_id
             WHERE a.task_id = ?
             ORDER BY a.created_at DESC LIMIT ?",
            [$taskId, $limit]
        );
    }

    public function getForWorkspace(int $workspaceId, int $limit = 30): array
    {
        return $this->db->fetchAll(
            "SELECT a.*, u.name AS user_name, u.avatar AS user_avatar
             FROM activities a JOIN users u ON u.id = a.user_id
             WHERE a.workspace_id = ?
             ORDER BY a.created_at DESC LIMIT ?",
            [$workspaceId, $limit]
        );
    }

    public function getRecent(int $userId, int $limit = 20): array
    {
        return $this->db->fetchAll(
            "SELECT a.*, u.name AS user_name, u.avatar AS user_avatar
             FROM activities a JOIN users u ON u.id = a.user_id
             WHERE a.user_id = ?
             ORDER BY a.created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            "INSERT INTO activities (user_id, type, description, workspace_id, project_id, task_id, created_at)
             VALUES (?,?,?,?,?,?,NOW())",
            [$data['user_id'], $data['type'], $data['description'],
             $data['workspace_id'] ?? null, $data['project_id'] ?? null, $data['task_id'] ?? null]
        );
    }
}

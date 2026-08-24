<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Project extends Model
{
    protected string $table = 'projects';

    public function getForUser(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, w.name AS workspace_name, u.name AS owner_name,
                    (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id) AS total_tasks,
                    (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id AND t.status = 'done') AS done_tasks,
                    (SELECT COUNT(*) FROM project_members pm2 WHERE pm2.project_id = p.id) AS member_count
             FROM projects p
             JOIN project_members pm ON pm.project_id = p.id AND pm.user_id = ?
             JOIN workspaces w ON w.id = p.workspace_id
             JOIN users u ON u.id = p.owner_id
             WHERE p.status != 'archived'
             ORDER BY p.updated_at DESC",
            [$userId]
        );
    }

    public function getForWorkspace(int $workspaceId): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, u.name AS owner_name,
                    (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id) AS total_tasks,
                    (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id AND t.status = 'done') AS done_tasks
             FROM projects p
             JOIN users u ON u.id = p.owner_id
             WHERE p.workspace_id = ?
             ORDER BY p.created_at DESC",
            [$workspaceId]
        );
    }

    public function findWithDetails(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT p.*, w.name AS workspace_name, w.slug AS workspace_slug, u.name AS owner_name
             FROM projects p
             JOIN workspaces w ON w.id = p.workspace_id
             JOIN users u ON u.id = p.owner_id
             WHERE p.id = ? LIMIT 1",
            [$id]
        );
    }

    public function create(array $data): int
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $columns      = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        return $this->db->insert(
            "INSERT INTO projects ({$columns}) VALUES ({$placeholders})",
            array_values($data)
        );
    }

    public function update(int $id, array $data): int
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $sets = implode(', ', array_map(fn($c) => "{$c} = ?", array_keys($data)));
        return $this->db->execute(
            "UPDATE projects SET {$sets} WHERE id = ?",
            [...array_values($data), $id]
        );
    }

    public function isMember(int $projectId, int $userId): bool
    {
        $row = $this->db->fetchOne(
            "SELECT id FROM project_members WHERE project_id = ? AND user_id = ? LIMIT 1",
            [$projectId, $userId]
        );
        return $row !== null;
    }

    public function getMemberRole(int $projectId, int $userId): ?string
    {
        $row = $this->db->fetchOne(
            "SELECT role FROM project_members WHERE project_id = ? AND user_id = ? LIMIT 1",
            [$projectId, $userId]
        );
        return $row['role'] ?? null;
    }

    public function getMembers(int $projectId): array
    {
        return $this->db->fetchAll(
            "SELECT u.id, u.name, u.email, u.avatar, u.job_title, pm.role, pm.joined_at
             FROM project_members pm
             JOIN users u ON u.id = pm.user_id
             WHERE pm.project_id = ?
             ORDER BY pm.role ASC, u.name ASC",
            [$projectId]
        );
    }

    public function addMember(int $projectId, int $userId, string $role = 'member'): void
    {
        $this->db->execute(
            "INSERT IGNORE INTO project_members (project_id, user_id, role) VALUES (?,?,?)",
            [$projectId, $userId, $role]
        );
    }

    public function removeMember(int $projectId, int $userId): void
    {
        $this->db->execute(
            "DELETE FROM project_members WHERE project_id = ? AND user_id = ?",
            [$projectId, $userId]
        );
    }

    public function getStats(int $projectId): array
    {
        $stats = $this->db->fetchOne(
            "SELECT
                COUNT(*) AS total_tasks,
                SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) AS done_tasks,
                SUM(CASE WHEN status = 'backlog' THEN 1 ELSE 0 END) AS backlog_tasks,
                SUM(CASE WHEN status = 'todo' THEN 1 ELSE 0 END) AS todo_tasks,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress_tasks,
                SUM(CASE WHEN status = 'in_review' THEN 1 ELSE 0 END) AS in_review_tasks,
                SUM(CASE WHEN due_date < CURDATE() AND status != 'done' THEN 1 ELSE 0 END) AS overdue_tasks,
                SUM(estimated_hours) AS total_estimated,
                SUM(actual_hours) AS total_actual
             FROM tasks WHERE project_id = ?",
            [$projectId]
        );
        return $stats ?? [];
    }

    public function getProgressPercent(int $projectId): int
    {
        $stats = $this->getStats($projectId);
        $total = (int)($stats['total_tasks'] ?? 0);
        $done  = (int)($stats['done_tasks']  ?? 0);
        if ($total === 0) return 0;
        return (int) round(($done / $total) * 100);
    }

    public function keyExists(int $workspaceId, string $key, int $excludeId = 0): bool
    {
        $row = $this->db->fetchOne(
            "SELECT id FROM projects WHERE workspace_id = ? AND `key` = ? AND id != ? LIMIT 1",
            [$workspaceId, strtoupper($key), $excludeId]
        );
        return $row !== null;
    }

    public function canAccess(int $projectId, int $userId): bool
    {
        // Super admin or project member
        $user = $this->db->fetchOne("SELECT role FROM users WHERE id = ? LIMIT 1", [$userId]);
        if ($user && $user['role'] === 'super_admin') return true;
        return $this->isMember($projectId, $userId);
    }

    public function getAll(): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, w.name AS workspace_name, u.name AS owner_name,
                    (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id) AS total_tasks
             FROM projects p
             JOIN workspaces w ON w.id = p.workspace_id
             JOIN users u ON u.id = p.owner_id
             ORDER BY p.created_at DESC"
        );
    }

    public function getTotalCount(): int { return $this->count(); }
    public function getActiveCount(): int { return $this->count("status = 'active'"); }
    public function getCompletedCount(): int { return $this->count("status = 'completed'"); }
}

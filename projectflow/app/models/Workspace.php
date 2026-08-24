<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Workspace extends Model
{
    protected string $table = 'workspaces';

    public function getForUser(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT w.*, u.name AS owner_name,
                    (SELECT COUNT(*) FROM workspace_members wm2 WHERE wm2.workspace_id = w.id) AS member_count,
                    (SELECT COUNT(*) FROM projects p WHERE p.workspace_id = w.id) AS project_count
             FROM workspaces w
             JOIN workspace_members wm ON wm.workspace_id = w.id AND wm.user_id = ?
             JOIN users u ON u.id = w.owner_id
             ORDER BY w.created_at DESC",
            [$userId]
        );
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->db->fetchOne(
            "SELECT w.*, u.name AS owner_name FROM workspaces w
             JOIN users u ON u.id = w.owner_id
             WHERE w.slug = ? LIMIT 1",
            [$slug]
        );
    }

    public function create(array $data): int
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $columns      = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        return $this->db->insert(
            "INSERT INTO workspaces ({$columns}) VALUES ({$placeholders})",
            array_values($data)
        );
    }

    public function update(int $id, array $data): int
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $sets = implode(', ', array_map(fn($c) => "{$c} = ?", array_keys($data)));
        return $this->db->execute(
            "UPDATE workspaces SET {$sets} WHERE id = ?",
            [...array_values($data), $id]
        );
    }

    public function getMembers(int $workspaceId): array
    {
        return $this->db->fetchAll(
            "SELECT u.id, u.name, u.email, u.avatar, u.job_title, wm.role, wm.joined_at
             FROM workspace_members wm
             JOIN users u ON u.id = wm.user_id
             WHERE wm.workspace_id = ?
             ORDER BY wm.role ASC, u.name ASC",
            [$workspaceId]
        );
    }

    public function isMember(int $workspaceId, int $userId): bool
    {
        $row = $this->db->fetchOne(
            "SELECT id FROM workspace_members WHERE workspace_id = ? AND user_id = ? LIMIT 1",
            [$workspaceId, $userId]
        );
        return $row !== null;
    }

    public function getMemberRole(int $workspaceId, int $userId): ?string
    {
        $row = $this->db->fetchOne(
            "SELECT role FROM workspace_members WHERE workspace_id = ? AND user_id = ? LIMIT 1",
            [$workspaceId, $userId]
        );
        return $row['role'] ?? null;
    }

    public function addMember(int $workspaceId, int $userId, string $role = 'member'): void
    {
        $this->db->execute(
            "INSERT IGNORE INTO workspace_members (workspace_id, user_id, role) VALUES (?,?,?)",
            [$workspaceId, $userId, $role]
        );
    }

    public function removeMember(int $workspaceId, int $userId): void
    {
        $this->db->execute(
            "DELETE FROM workspace_members WHERE workspace_id = ? AND user_id = ?",
            [$workspaceId, $userId]
        );
    }

    public function updateMemberRole(int $workspaceId, int $userId, string $role): void
    {
        $this->db->execute(
            "UPDATE workspace_members SET role = ? WHERE workspace_id = ? AND user_id = ?",
            [$role, $workspaceId, $userId]
        );
    }

    public function slugExists(string $slug, int $excludeId = 0): bool
    {
        $row = $this->db->fetchOne(
            "SELECT id FROM workspaces WHERE slug = ? AND id != ? LIMIT 1",
            [$slug, $excludeId]
        );
        return $row !== null;
    }

    public function getAll(): array
    {
        return $this->db->fetchAll(
            "SELECT w.*, u.name AS owner_name,
                    (SELECT COUNT(*) FROM workspace_members wm WHERE wm.workspace_id = w.id) AS member_count,
                    (SELECT COUNT(*) FROM projects p WHERE p.workspace_id = w.id) AS project_count
             FROM workspaces w JOIN users u ON u.id = w.owner_id
             ORDER BY w.created_at DESC"
        );
    }

    public function getTotalCount(): int
    {
        return $this->count();
    }
}

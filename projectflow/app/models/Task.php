<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Task extends Model
{
    protected string $table = 'tasks';

    public function getForProject(int $projectId, array $filters = []): array
    {
        $params = [$projectId];
        $where  = ['t.project_id = ?'];

        if (!empty($filters['status'])) {
            $where[] = 't.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['priority'])) {
            $where[] = 't.priority = ?';
            $params[] = $filters['priority'];
        }
        if (!empty($filters['assigned_to'])) {
            $where[] = 't.assigned_to = ?';
            $params[] = (int)$filters['assigned_to'];
        }
        if (!empty($filters['label_id'])) {
            $where[] = 'EXISTS (SELECT 1 FROM task_labels tl WHERE tl.task_id = t.id AND tl.label_id = ?)';
            $params[] = (int)$filters['label_id'];
        }
        if (!empty($filters['search'])) {
            $where[] = 't.title LIKE ?';
            $params[] = '%' . $filters['search'] . '%';
        }

        $whereStr = implode(' AND ', $where);
        $order    = match ($filters['sort'] ?? 'position') {
            'priority' => 't.priority ASC',
            'due_date' => 't.due_date ASC',
            default    => 't.position ASC, t.id ASC',
        };

        return $this->db->fetchAll(
            "SELECT t.*,
                    u.name AS assignee_name, u.avatar AS assignee_avatar,
                    c.name AS creator_name,
                    m.name AS milestone_name
             FROM tasks t
             LEFT JOIN users u ON u.id = t.assigned_to
             LEFT JOIN users c ON c.id = t.created_by
             LEFT JOIN milestones m ON m.id = t.milestone_id
             WHERE {$whereStr}
             ORDER BY {$order}",
            $params
        );
    }

    public function getForBoard(int $projectId, array $filters = []): array
    {
        $tasks = $this->getForProject($projectId, $filters);
        // Group by status
        $board = [
            'backlog'     => [],
            'todo'        => [],
            'in_progress' => [],
            'in_review'   => [],
            'done'        => [],
        ];
        foreach ($tasks as $task) {
            $status = str_replace(' ', '_', strtolower($task['status']));
            if (isset($board[$status])) {
                $board[$status][] = $task;
            } else {
                $board['backlog'][] = $task;
            }
        }
        return $board;
    }

    public function findWithDetails(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT t.*,
                    u.name AS assignee_name, u.avatar AS assignee_avatar,
                    c.name AS creator_name,
                    m.name AS milestone_name,
                    p.name AS project_name, p.key AS project_key,
                    w.id AS workspace_id, w.name AS workspace_name
             FROM tasks t
             LEFT JOIN users u ON u.id = t.assigned_to
             LEFT JOIN users c ON c.id = t.created_by
             LEFT JOIN milestones m ON m.id = t.milestone_id
             LEFT JOIN projects p ON p.id = t.project_id
             LEFT JOIN workspaces w ON w.id = p.workspace_id
             WHERE t.id = ? LIMIT 1",
            [$id]
        );
    }

    public function create(array $data): int
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        // Auto-set position
        if (!isset($data['position'])) {
            $max = $this->db->fetchOne(
                "SELECT MAX(position) AS max_pos FROM tasks WHERE project_id = ? AND status = ?",
                [$data['project_id'], $data['status'] ?? 'backlog']
            );
            $data['position'] = (int)($max['max_pos'] ?? 0) + 1;
        }
        $columns      = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        return $this->db->insert(
            "INSERT INTO tasks ({$columns}) VALUES ({$placeholders})",
            array_values($data)
        );
    }

    public function update(int $id, array $data): int
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $sets = implode(', ', array_map(fn($c) => "{$c} = ?", array_keys($data)));
        return $this->db->execute(
            "UPDATE tasks SET {$sets} WHERE id = ?",
            [...array_values($data), $id]
        );
    }

    public function move(int $id, string $status, int $position): void
    {
        $this->db->execute(
            "UPDATE tasks SET status = ?, position = ?, updated_at = NOW() WHERE id = ?",
            [$status, $position, $id]
        );
    }

    public function getAssignedTo(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT t.*, p.name AS project_name, p.key AS project_key
             FROM tasks t
             JOIN projects p ON p.id = t.project_id
             WHERE t.assigned_to = ? AND t.status != 'done'
             ORDER BY t.due_date ASC, t.priority DESC",
            [$userId]
        );
    }

    public function getOverdue(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT t.*, p.name AS project_name
             FROM tasks t
             JOIN projects p ON p.id = t.project_id
             WHERE t.assigned_to = ? AND t.due_date < CURDATE() AND t.status != 'done'
             ORDER BY t.due_date ASC",
            [$userId]
        );
    }

    public function getSubtasks(int $parentId): array
    {
        return $this->db->fetchAll(
            "SELECT t.*, u.name AS assignee_name FROM tasks t
             LEFT JOIN users u ON u.id = t.assigned_to
             WHERE t.parent_task_id = ? ORDER BY t.position ASC",
            [$parentId]
        );
    }

    public function getLabels(int $taskId): array
    {
        return $this->db->fetchAll(
            "SELECT l.* FROM labels l
             JOIN task_labels tl ON tl.label_id = l.id
             WHERE tl.task_id = ?",
            [$taskId]
        );
    }

    public function setLabels(int $taskId, array $labelIds): void
    {
        $this->db->execute("DELETE FROM task_labels WHERE task_id = ?", [$taskId]);
        foreach ($labelIds as $labelId) {
            $this->db->execute(
                "INSERT IGNORE INTO task_labels (task_id, label_id) VALUES (?,?)",
                [$taskId, (int)$labelId]
            );
        }
    }

    public function getDependencies(int $taskId): array
    {
        return $this->db->fetchAll(
            "SELECT t.id, t.title, t.status FROM tasks t
             JOIN task_dependencies td ON td.depends_on_id = t.id
             WHERE td.task_id = ?",
            [$taskId]
        );
    }

    public function getUpcomingDeadlines(int $userId, int $days = 7): array
    {
        return $this->db->fetchAll(
            "SELECT t.*, p.name AS project_name FROM tasks t
             JOIN projects p ON p.id = t.project_id
             WHERE t.assigned_to = ?
               AND t.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
               AND t.status != 'done'
             ORDER BY t.due_date ASC",
            [$userId, $days]
        );
    }

    public function getTotalCount(): int { return $this->count(); }

    public function getCompletedCount(): int
    {
        return $this->count("status = 'done'");
    }

    public function getOverdueCount(): int
    {
        return $this->count("due_date < CURDATE() AND status != 'done'");
    }

    public function getStatusCountsForUser(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT status, COUNT(*) AS cnt FROM tasks WHERE assigned_to = ? GROUP BY status",
            [$userId]
        );
    }

    public function getPriorityCountsForProject(int $projectId): array
    {
        return $this->db->fetchAll(
            "SELECT priority, COUNT(*) AS cnt FROM tasks WHERE project_id = ? GROUP BY priority",
            [$projectId]
        );
    }

    public function getWorkloadByMember(int $projectId): array
    {
        return $this->db->fetchAll(
            "SELECT u.id, u.name, u.avatar, COUNT(*) AS task_count,
                    SUM(CASE WHEN t.status = 'done' THEN 1 ELSE 0 END) AS done_count
             FROM tasks t
             JOIN users u ON u.id = t.assigned_to
             WHERE t.project_id = ?
             GROUP BY u.id, u.name, u.avatar",
            [$projectId]
        );
    }

    public function getCompletedOverTime(int $projectId, int $days = 30): array
    {
        return $this->db->fetchAll(
            "SELECT DATE(updated_at) AS date, COUNT(*) AS count
             FROM tasks
             WHERE project_id = ? AND status = 'done'
               AND updated_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
             GROUP BY DATE(updated_at)
             ORDER BY date ASC",
            [$projectId, $days]
        );
    }
}

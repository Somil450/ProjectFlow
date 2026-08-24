<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

class Milestone extends Model
{
    protected string $table = 'milestones';

    public function getForProject(int $projectId): array
    {
        return $this->db->fetchAll(
            "SELECT m.*,
                    COUNT(t.id) AS total_tasks,
                    SUM(CASE WHEN t.status = 'done' THEN 1 ELSE 0 END) AS done_tasks
             FROM milestones m
             LEFT JOIN tasks t ON t.milestone_id = m.id
             WHERE m.project_id = ?
             GROUP BY m.id
             ORDER BY m.due_date ASC",
            [$projectId]
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            "INSERT INTO milestones (project_id, name, description, start_date, due_date, status, created_at, updated_at)
             VALUES (?,?,?,?,?,?,NOW(),NOW())",
            [$data['project_id'], $data['name'], $data['description'] ?? null,
             $data['start_date'] ?? null, $data['due_date'] ?? null, $data['status'] ?? 'open']
        );
    }

    public function update(int $id, array $data): int
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $sets = implode(', ', array_map(fn($c) => "{$c} = ?", array_keys($data)));
        return $this->db->execute(
            "UPDATE milestones SET {$sets} WHERE id = ?",
            [...array_values($data), $id]
        );
    }

    public function getProgress(int $id): int
    {
        $row = $this->db->fetchOne(
            "SELECT COUNT(*) AS total, SUM(CASE WHEN status='done' THEN 1 ELSE 0 END) AS done
             FROM tasks WHERE milestone_id = ?",
            [$id]
        );
        $total = (int)($row['total'] ?? 0);
        $done  = (int)($row['done']  ?? 0);
        return $total > 0 ? (int)round($done / $total * 100) : 0;
    }
}

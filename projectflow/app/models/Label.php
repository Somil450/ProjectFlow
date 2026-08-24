<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

class Label extends Model
{
    protected string $table = 'labels';

    public function getForProject(int $projectId): array
    {
        return $this->db->fetchAll(
            "SELECT l.*,
                    (SELECT COUNT(*) FROM task_labels tl WHERE tl.label_id = l.id) AS task_count
             FROM labels l WHERE l.project_id = ? ORDER BY l.name ASC",
            [$projectId]
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            "INSERT INTO labels (project_id, name, color, created_at) VALUES (?,?,?,NOW())",
            [$data['project_id'], $data['name'], $data['color'] ?? '#6366f1']
        );
    }

    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE labels SET name = ?, color = ? WHERE id = ?",
            [$data['name'], $data['color'], $id]
        );
    }
}

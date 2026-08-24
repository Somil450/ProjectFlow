<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Controller;
use App\Models\Notification;

class SearchController extends Controller
{
    public function results(array $params): void
    {
        $user  = $this->requireAuth();
        $query = trim($_GET['q'] ?? '');
        $type  = $_GET['type'] ?? 'all';

        $results = ['projects'=>[],'tasks'=>[],'comments'=>[],'users'=>[]];

        if (strlen($query) >= 2) {
            $db = \Core\Database::getInstance();
            $q  = '%' . $query . '%';

            if (in_array($type,['all','projects'])) {
                $results['projects'] = $db->fetchAll(
                    "SELECT p.id, p.name, p.status, p.priority, w.name AS workspace_name
                     FROM projects p
                     JOIN project_members pm ON pm.project_id = p.id AND pm.user_id = ?
                     JOIN workspaces w ON w.id = p.workspace_id
                     WHERE p.name LIKE ? OR p.description LIKE ?
                     LIMIT 10",
                    [$user['id'], $q, $q]
                );
            }
            if (in_array($type,['all','tasks'])) {
                $results['tasks'] = $db->fetchAll(
                    "SELECT t.id, t.title, t.status, t.priority, p.name AS project_name
                     FROM tasks t
                     JOIN projects p ON p.id = t.project_id
                     JOIN project_members pm ON pm.project_id = p.id AND pm.user_id = ?
                     WHERE t.title LIKE ? OR t.description LIKE ?
                     LIMIT 10",
                    [$user['id'], $q, $q]
                );
            }
            if (in_array($type,['all','comments'])) {
                $results['comments'] = $db->fetchAll(
                    "SELECT c.id, c.content, c.task_id, t.title AS task_title, u.name AS user_name
                     FROM comments c
                     JOIN tasks t ON t.id = c.task_id
                     JOIN projects p ON p.id = t.project_id
                     JOIN project_members pm ON pm.project_id = p.id AND pm.user_id = ?
                     JOIN users u ON u.id = c.user_id
                     WHERE c.content LIKE ?
                     LIMIT 10",
                    [$user['id'], $q]
                );
            }
            if ($user['role'] === 'super_admin' && in_array($type,['all','users'])) {
                $results['users'] = $db->fetchAll(
                    "SELECT id, name, email, role, avatar FROM users
                     WHERE name LIKE ? OR email LIKE ? LIMIT 10",
                    [$q, $q]
                );
            }
        }

        $notifModel = new Notification();
        $this->view('search.results',[
            'user'        => $user,
            'query'       => $query,
            'type'        => $type,
            'results'     => $results,
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
        ]);
    }
}

<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Controller;
use App\Models\Task;
use App\Models\Project;
use App\Models\Label;
use App\Models\Milestone;
use App\Models\Notification;

class KanbanController extends Controller
{
    public function board(array $params): void
    {
        $user         = $this->requireAuth();
        $projectModel = new Project();
        $project      = $projectModel->findWithDetails((int)$params['id']);

        if (!$project) { http_response_code(404); include BASE_PATH . '/app/views/errors/404.php'; exit; }
        if (!$projectModel->canAccess($project['id'], $user['id'])) {
            http_response_code(403); include BASE_PATH . '/app/views/errors/403.php'; exit;
        }

        $taskModel    = new Task();
        $labelModel   = new Label();
        $milestoneModel = new Milestone();
        $notifModel   = new Notification();

        $filters = [
            'assigned_to' => $_GET['assigned_to'] ?? '',
            'priority'    => $_GET['priority']    ?? '',
            'label_id'    => $_GET['label_id']    ?? '',
            'search'      => $_GET['search']      ?? '',
        ];

        $board      = $taskModel->getForBoard($project['id'], $filters);
        $members    = $projectModel->getMembers($project['id']);
        $labels     = $labelModel->getForProject($project['id']);
        $milestones = $milestoneModel->getForProject($project['id']);

        // Attach labels to each task
        foreach ($board as $status => &$tasks) {
            foreach ($tasks as &$task) {
                $task['labels'] = $taskModel->getLabels($task['id']);
            }
        }

        $this->view('projects.board', [
            'user'        => $user,
            'project'     => $project,
            'board'       => $board,
            'members'     => $members,
            'labels'      => $labels,
            'milestones'  => $milestones,
            'filters'     => $filters,
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
            'flash'       => flash(),
        ]);
    }
}

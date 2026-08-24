<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\Comment;
use App\Models\Attachment;
use App\Models\Notification;

class ApiController extends Controller
{
    private function getUser(): array
    {
        if (!$this->isAuthenticated()) {
            $this->json(['error'=>'Unauthenticated'],401);
            exit;
        }
        return $this->auth();
    }

    // ── Projects ──────────────────────────────────────────────
    public function listProjects(array $params): void
    {
        $user  = $this->getUser();
        $model = new Project();
        $this->json($model->getForUser($user['id']));
    }

    public function getProject(array $params): void
    {
        $user    = $this->getUser();
        $model   = new Project();
        $project = $model->findWithDetails((int)$params['id']);
        if (!$project || !$model->canAccess($project['id'],$user['id'])) {
            $this->json(['error'=>'Not found or forbidden'],404);
        }
        $project['stats'] = $model->getStats($project['id']);
        $project['progress'] = $model->getProgressPercent($project['id']);
        $this->json($project);
    }

    public function createProject(array $params): void { $this->json(['error'=>'Use web form'],422); }
    public function updateProject(array $params): void { $this->json(['error'=>'Use web form'],422); }
    public function deleteProject(array $params): void { $this->json(['error'=>'Use web form'],422); }

    // ── Tasks ─────────────────────────────────────────────────
    public function listTasks(array $params): void
    {
        $user      = $this->getUser();
        $projectId = (int)($_GET['project_id'] ?? 0);
        if (!$projectId) { $this->json(['error'=>'project_id required'],422); }

        $model = new Task();
        $proj  = new Project();
        if (!$proj->canAccess($projectId,$user['id'])) { $this->json(['error'=>'Forbidden'],403); }

        $filters = ['status'=>$_GET['status']??'','priority'=>$_GET['priority']??'','assigned_to'=>$_GET['assigned_to']??''];
        $tasks = $model->getForProject($projectId,$filters);
        foreach ($tasks as &$t) { $t['labels'] = $model->getLabels($t['id']); }
        $this->json($tasks);
    }

    public function getTask(array $params): void
    {
        $user  = $this->getUser();
        $model = new Task();
        $task  = $model->findWithDetails((int)$params['id']);
        if (!$task) { $this->json(['error'=>'Not found'],404); }

        $proj = new Project();
        if (!$proj->canAccess($task['project_id'],$user['id'])) { $this->json(['error'=>'Forbidden'],403); }

        $task['labels']   = $model->getLabels($task['id']);
        $task['subtasks'] = $model->getSubtasks($task['id']);
        $this->json($task);
    }

    public function createTask(array $params): void
    {
        // Delegate to TaskController logic
        (new TaskController())->create($params);
    }

    public function updateTask(array $params): void
    {
        (new TaskController())->edit($params);
    }

    public function deleteTask(array $params): void
    {
        (new TaskController())->delete($params);
    }

    public function updateTaskStatus(array $params): void
    {
        (new TaskController())->updateStatus($params);
    }

    public function moveTask(array $params): void
    {
        (new TaskController())->move($params);
    }

    // ── Comments ─────────────────────────────────────────────
    public function addComment(array $params): void
    {
        (new CommentController())->create($params);
    }

    public function updateComment(array $params): void
    {
        (new CommentController())->edit($params);
    }

    public function deleteComment(array $params): void
    {
        (new CommentController())->delete($params);
    }

    // ── Attachments ──────────────────────────────────────────
    public function uploadAttachment(array $params): void
    {
        (new AttachmentController())->upload($params);
    }

    public function deleteAttachment(array $params): void
    {
        (new AttachmentController())->delete($params);
    }

    // ── Notifications ─────────────────────────────────────────
    public function listNotifications(array $params): void
    {
        $user  = $this->getUser();
        $model = new Notification();
        $this->json([
            'notifications' => $model->getForUser($user['id'],20),
            'unread_count'  => $model->getUnreadCount($user['id']),
        ]);
    }

    public function markNotificationRead(array $params): void
    {
        (new NotificationController())->markRead($params);
    }

    public function markAllRead(array $params): void
    {
        (new NotificationController())->readAll($params);
    }

    // ── Board ────────────────────────────────────────────────
    public function getBoardData(array $params): void
    {
        $user      = $this->getUser();
        $projectId = (int)$params['id'];
        $model     = new Task();
        $proj      = new Project();

        if (!$proj->canAccess($projectId,$user['id'])) { $this->json(['error'=>'Forbidden'],403); }

        $board = $model->getForBoard($projectId);
        foreach ($board as $status => &$tasks) {
            foreach ($tasks as &$t) { $t['labels'] = $model->getLabels($t['id']); }
        }
        $this->json(['board'=>$board]);
    }

    // ── Search ────────────────────────────────────────────────
    public function search(array $params): void
    {
        (new SearchController())->results($params);
    }

    // ── Dashboard Stats ───────────────────────────────────────
    public function dashboardStats(array $params): void
    {
        $user      = $this->getUser();
        $taskModel = new Task();
        $projModel = new Project();

        $this->json([
            'my_tasks'         => count($taskModel->getAssignedTo($user['id'])),
            'overdue_tasks'    => count($taskModel->getOverdue($user['id'])),
            'total_projects'   => count($projModel->getForUser($user['id'])),
            'status_counts'    => $taskModel->getStatusCountsForUser($user['id']),
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use App\Models\Project;
use App\Models\Workspace;
use App\Models\Task;
use App\Models\Milestone;
use App\Models\Label;
use App\Models\Activity;
use App\Models\User;
use App\Models\Notification;

class ProjectController extends Controller
{
    private Project $model;

    public function __construct()
    {
        $this->model = new Project();
    }

    private function authorizeProject(int $projectId, array $user): array
    {
        $project = $this->model->findWithDetails($projectId);
        if (!$project) { http_response_code(404); include BASE_PATH . '/app/views/errors/404.php'; exit; }

        if ($user['role'] === 'super_admin') return $project;

        if (!$this->model->canAccess($projectId, $user['id'])) {
            http_response_code(403); include BASE_PATH . '/app/views/errors/403.php'; exit;
        }

        return $project;
    }

    public function index(array $params): void
    {
        $user     = $this->requireAuth();
        $projects = $this->model->getForUser($user['id']);

        if ($user['role'] === 'super_admin') {
            $projects = $this->model->getAll();
        }

        $this->view('projects.index', [
            'user'     => $user,
            'projects' => $projects,
            'flash'    => flash(),
        ]);
    }

    public function createForm(array $params): void
    {
        $user       = $this->requireAuth();
        $wsModel    = new Workspace();
        $workspaces = $wsModel->getForUser($user['id']);

        $this->view('projects.create', [
            'user'       => $user,
            'workspaces' => $workspaces,
        ]);
    }

    public function create(array $params): void
    {
        $this->validateCsrf();
        $user = $this->requireAuth();

        $name        = trim($this->input('name', ''));
        $workspaceId = (int)$this->input('workspace_id');
        $desc        = trim($this->input('description', ''));
        $status      = $this->input('status', 'planning');
        $priority    = $this->input('priority', 'medium');
        $startDate   = $this->input('start_date') ?: null;
        $dueDate     = $this->input('due_date') ?: null;
        $key         = strtoupper(trim($this->input('key', '')));

        $errors = [];
        if (strlen($name) < 3) $errors[] = 'Project name must be at least 3 characters.';
        if (!$workspaceId)     $errors[] = 'Please select a workspace.';
        if (!in_array($status, ['planning','active','on_hold','completed','archived'])) $status = 'planning';
        if (!in_array($priority, ['low','medium','high','critical'])) $priority = 'medium';

        // Check workspace access
        $wsModel = new Workspace();
        if (!$wsModel->isMember($workspaceId, $user['id']) && $user['role'] !== 'super_admin') {
            $errors[] = 'You do not have access to the selected workspace.';
        }

        // Generate or validate key
        if (empty($key)) {
            $key = generateKey($name);
        }
        if ($this->model->keyExists($workspaceId, $key)) {
            $i = 2;
            $base = $key;
            while ($this->model->keyExists($workspaceId, $key)) {
                $key = $base . $i++;
            }
        }

        if (!empty($errors)) {
            $this->view('projects.create', [
                'user'       => $user,
                'workspaces' => $wsModel->getForUser($user['id']),
                'errors'     => $errors,
                'old'        => $this->all(),
            ]);
            return;
        }

        $projectId = $this->model->create([
            'workspace_id' => $workspaceId,
            'name'         => $name,
            'key'          => $key,
            'description'  => $desc ?: null,
            'status'       => $status,
            'priority'     => $priority,
            'start_date'   => $startDate,
            'due_date'     => $dueDate,
            'owner_id'     => $user['id'],
        ]);

        // Add creator as manager
        $this->model->addMember($projectId, $user['id'], 'manager');

        // Create default task statuses
        $db = \Core\Database::getInstance();
        $defaultStatuses = [
            ['Backlog', '#94a3b8', 0],
            ['Todo', '#f59e0b', 1],
            ['In Progress', '#6366f1', 2],
            ['In Review', '#0ea5e9', 3],
            ['Done', '#10b981', 4],
        ];
        foreach ($defaultStatuses as [$sName, $sColor, $sPos]) {
            $db->execute(
                "INSERT INTO task_statuses (project_id, name, color, position) VALUES (?,?,?,?)",
                [$projectId, $sName, $sColor, $sPos]
            );
        }

        // Create default labels
        $defaultLabels = [['Bug','#ef4444'],['Feature','#6366f1'],['Documentation','#10b981']];
        foreach ($defaultLabels as [$lName, $lColor]) {
            $db->execute(
                "INSERT INTO labels (project_id, name, color, created_at) VALUES (?,?,?,NOW())",
                [$projectId, $lName, $lColor]
            );
        }

        logActivity($user['id'], 'project_created',
            "{$user['name']} created project \"{$name}\"",
            $workspaceId, $projectId
        );

        flash('success', "Project \"{$name}\" created successfully!");
        $this->redirect("/projects/{$projectId}");
    }

    public function show(array $params): void
    {
        $user    = $this->requireAuth();
        $project = $this->authorizeProject((int)$params['id'], $user);

        $taskModel      = new Task();
        $milestoneModel = new Milestone();
        $activityModel  = new Activity();
        $notifModel     = new Notification();

        $stats       = $this->model->getStats($project['id']);
        $progress    = $this->model->getProgressPercent($project['id']);
        $milestones  = $milestoneModel->getForProject($project['id']);
        $members     = $this->model->getMembers($project['id']);
        $activities  = $activityModel->getForProject($project['id'], 10);
        $recentTasks = $taskModel->getForProject($project['id'], ['sort' => 'updated']);

        $this->view('projects.show', [
            'user'        => $user,
            'project'     => $project,
            'stats'       => $stats,
            'progress'    => $progress,
            'milestones'  => $milestones,
            'members'     => $members,
            'activities'  => $activities,
            'recentTasks' => array_slice($recentTasks, 0, 5),
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
            'flash'       => flash(),
        ]);
    }

    public function editForm(array $params): void
    {
        $user    = $this->requireAuth();
        $project = $this->authorizeProject((int)$params['id'], $user);
        $role    = $this->model->getMemberRole($project['id'], $user['id']);

        if (!in_array($role, ['manager']) && $user['role'] !== 'super_admin') {
            http_response_code(403); include BASE_PATH . '/app/views/errors/403.php'; exit;
        }

        $wsModel    = new Workspace();
        $workspaces = $wsModel->getForUser($user['id']);

        $this->view('projects.edit', [
            'user'       => $user,
            'project'    => $project,
            'workspaces' => $workspaces,
        ]);
    }

    public function edit(array $params): void
    {
        $this->validateCsrf();
        $user    = $this->requireAuth();
        $project = $this->authorizeProject((int)$params['id'], $user);

        $name      = trim($this->input('name', ''));
        $desc      = trim($this->input('description', ''));
        $status    = $this->input('status', $project['status']);
        $priority  = $this->input('priority', $project['priority']);
        $startDate = $this->input('start_date') ?: null;
        $dueDate   = $this->input('due_date') ?: null;

        if (strlen($name) < 3) {
            $this->view('projects.edit', [
                'user'    => $user,
                'project' => $project,
                'error'   => 'Project name must be at least 3 characters.',
            ]);
            return;
        }

        $this->model->update($project['id'], [
            'name'        => $name,
            'description' => $desc ?: null,
            'status'      => $status,
            'priority'    => $priority,
            'start_date'  => $startDate,
            'due_date'    => $dueDate,
        ]);

        logActivity($user['id'], 'project_updated',
            "{$user['name']} updated project \"{$name}\"",
            $project['workspace_id'], $project['id']
        );

        flash('success', 'Project updated successfully!');
        $this->redirect("/projects/{$project['id']}");
    }

    public function delete(array $params): void
    {
        $this->validateCsrf();
        $user    = $this->requireAuth();
        $project = $this->authorizeProject((int)$params['id'], $user);
        $role    = $this->model->getMemberRole($project['id'], $user['id']);

        if (!in_array($role, ['manager']) && $user['role'] !== 'super_admin') {
            http_response_code(403); include BASE_PATH . '/app/views/errors/403.php'; exit;
        }

        $this->model->delete($project['id']);
        flash('success', "Project \"{$project['name']}\" deleted.");
        $this->redirect('/projects');
    }

    public function tasks(array $params): void
    {
        $user    = $this->requireAuth();
        $project = $this->authorizeProject((int)$params['id'], $user);

        $filters = [
            'status'      => $_GET['status']      ?? '',
            'priority'    => $_GET['priority']    ?? '',
            'assigned_to' => $_GET['assigned_to'] ?? '',
            'search'      => $_GET['search']      ?? '',
        ];

        $taskModel  = new Task();
        $labelModel = new Label();
        $notifModel = new Notification();

        $tasks   = $taskModel->getForProject($project['id'], $filters);
        $members = $this->model->getMembers($project['id']);
        $labels  = $labelModel->getForProject($project['id']);

        $this->view('projects.tasks', [
            'user'        => $user,
            'project'     => $project,
            'tasks'       => $tasks,
            'members'     => $members,
            'labels'      => $labels,
            'filters'     => $filters,
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
            'flash'       => flash(),
        ]);
    }

    public function calendar(array $params): void
    {
        $user    = $this->requireAuth();
        $project = $this->authorizeProject((int)$params['id'], $user);

        $taskModel      = new Task();
        $milestoneModel = new Milestone();
        $notifModel     = new Notification();

        $tasks      = $taskModel->getForProject($project['id']);
        $milestones = $milestoneModel->getForProject($project['id']);

        // Format for calendar JSON
        $events = [];
        foreach ($tasks as $task) {
            if ($task['due_date']) {
                $events[] = [
                    'id'    => 'task-' . $task['id'],
                    'title' => $task['title'],
                    'start' => $task['due_date'],
                    'color' => match($task['priority']) {
                        'critical' => '#ef4444',
                        'high'     => '#f59e0b',
                        'medium'   => '#6366f1',
                        default    => '#94a3b8',
                    },
                    'url'   => "/tasks/{$task['id']}",
                    'type'  => 'task',
                ];
            }
        }
        foreach ($milestones as $ms) {
            if ($ms['due_date']) {
                $events[] = [
                    'id'    => 'ms-' . $ms['id'],
                    'title' => '🏁 ' . $ms['name'],
                    'start' => $ms['due_date'],
                    'color' => '#10b981',
                    'type'  => 'milestone',
                ];
            }
        }

        $this->view('projects.calendar', [
            'user'        => $user,
            'project'     => $project,
            'events'      => json_encode($events),
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
        ]);
    }

    public function analytics(array $params): void
    {
        $user    = $this->requireAuth();
        $project = $this->authorizeProject((int)$params['id'], $user);

        $taskModel      = new Task();
        $milestoneModel = new Milestone();
        $activityModel  = new Activity();
        $notifModel     = new Notification();

        $stats            = $this->model->getStats($project['id']);
        $progress         = $this->model->getProgressPercent($project['id']);
        $priorityCounts   = $taskModel->getPriorityCountsForProject($project['id']);
        $statusCounts     = [];
        $tasks            = $taskModel->getForProject($project['id']);
        $workload         = $taskModel->getWorkloadByMember($project['id']);
        $milestones       = $milestoneModel->getForProject($project['id']);
        $activities       = $activityModel->getForProject($project['id'], 10);
        $completedOverTime= $taskModel->getCompletedOverTime($project['id'], 30);

        // Status counts
        $statusMap = ['backlog'=>0,'todo'=>0,'in_progress'=>0,'in_review'=>0,'done'=>0];
        foreach ($tasks as $t) {
            $s = str_replace(' ', '_', strtolower($t['status']));
            if (isset($statusMap[$s])) $statusMap[$s]++;
        }

        $this->view('projects.analytics', [
            'user'             => $user,
            'project'          => $project,
            'stats'            => $stats,
            'progress'         => $progress,
            'priorityCounts'   => $priorityCounts,
            'statusCounts'     => $statusMap,
            'workload'         => $workload,
            'milestones'       => $milestones,
            'activities'       => $activities,
            'completedOverTime'=> $completedOverTime,
            'unreadNotifs'     => $notifModel->getUnreadCount($user['id']),
        ]);
    }

    public function members(array $params): void
    {
        $user    = $this->requireAuth();
        $project = $this->authorizeProject((int)$params['id'], $user);
        $members = $this->model->getMembers($project['id']);
        $notifModel = new Notification();

        $this->view('projects.members', [
            'user'        => $user,
            'project'     => $project,
            'members'     => $members,
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
            'flash'       => flash(),
        ]);
    }

    public function addMember(array $params): void
    {
        $this->validateCsrf();
        $user    = $this->requireAuth();
        $project = $this->authorizeProject((int)$params['id'], $user);
        $role    = $this->model->getMemberRole($project['id'], $user['id']);

        if (!in_array($role, ['manager']) && $user['role'] !== 'super_admin') {
            http_response_code(403); include BASE_PATH . '/app/views/errors/403.php'; exit;
        }

        $email   = strtolower(trim($this->input('email', '')));
        $newRole = $this->input('role', 'member');
        if (!in_array($newRole, ['manager','member'])) $newRole = 'member';

        $newUser = (new User())->findByEmail($email);
        if (!$newUser) {
            flash('error', 'No user found with that email.');
            $this->redirect("/projects/{$project['id']}/members");
            return;
        }

        if ($this->model->isMember($project['id'], $newUser['id'])) {
            flash('error', 'User is already a project member.');
            $this->redirect("/projects/{$project['id']}/members");
            return;
        }

        $this->model->addMember($project['id'], $newUser['id'], $newRole);

        createNotification(
            $newUser['id'], 'project_added',
            'Added to Project',
            "{$user['name']} added you to project \"{$project['name']}\"",
            "/projects/{$project['id']}"
        );

        logActivity($user['id'], 'member_added',
            "{$user['name']} added {$newUser['name']} to project \"{$project['name']}\"",
            $project['workspace_id'], $project['id']
        );

        flash('success', "{$newUser['name']} added to project.");
        $this->redirect("/projects/{$project['id']}/members");
    }

    public function removeMember(array $params): void
    {
        $this->validateCsrf();
        $user    = $this->requireAuth();
        $project = $this->authorizeProject((int)$params['id'], $user);
        $role    = $this->model->getMemberRole($project['id'], $user['id']);

        if (!in_array($role, ['manager']) && $user['role'] !== 'super_admin') {
            http_response_code(403); include BASE_PATH . '/app/views/errors/403.php'; exit;
        }

        $memberId = (int)$this->input('user_id');
        if ($memberId === $project['owner_id']) {
            flash('error', 'Cannot remove the project owner.');
            $this->redirect("/projects/{$project['id']}/members");
            return;
        }

        $this->model->removeMember($project['id'], $memberId);
        flash('success', 'Member removed from project.');
        $this->redirect("/projects/{$project['id']}/members");
    }
}

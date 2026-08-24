<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use App\Models\Task;
use App\Models\Project;
use App\Models\Milestone;
use App\Models\Label;
use App\Models\Comment;
use App\Models\Attachment;
use App\Models\Activity;
use App\Models\User;
use App\Models\Notification;

class TaskController extends Controller
{
    private Task $model;
    private Project $projectModel;

    public function __construct()
    {
        $this->model        = new Task();
        $this->projectModel = new Project();
    }

    private function authorizeTask(int $taskId, array $user): array
    {
        $task = $this->model->findWithDetails($taskId);
        if (!$task) { http_response_code(404); include BASE_PATH . '/app/views/errors/404.php'; exit; }

        if ($user['role'] !== 'super_admin' && !$this->projectModel->canAccess($task['project_id'], $user['id'])) {
            http_response_code(403); include BASE_PATH . '/app/views/errors/403.php'; exit;
        }
        return $task;
    }

    public function myTasks(array $params): void
    {
        $user = $this->requireAuth();

        $filters = [
            'status'   => $_GET['status']   ?? '',
            'priority' => $_GET['priority'] ?? '',
        ];

        $tasks      = $this->model->getAssignedTo($user['id']);
        $overdue    = $this->model->getOverdue($user['id']);
        $upcoming   = $this->model->getUpcomingDeadlines($user['id'], 7);
        $notifModel = new Notification();

        $this->view('tasks.my_tasks', [
            'user'        => $user,
            'tasks'       => $tasks,
            'overdue'     => $overdue,
            'upcoming'    => $upcoming,
            'filters'     => $filters,
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
            'flash'       => flash(),
        ]);
    }

    public function create(array $params): void
    {
        $this->validateCsrf();
        $user = $this->requireAuth();

        $projectId  = (int)$this->input('project_id');
        $project    = $this->projectModel->findWithDetails($projectId);

        if (!$project || !$this->projectModel->canAccess($projectId, $user['id'])) {
            $this->json(['error' => 'Access denied'], 403);
        }

        $title       = trim($this->input('title', ''));
        $desc        = trim($this->input('description', ''));
        $status      = $this->input('status', 'backlog');
        $priority    = $this->input('priority', 'medium');
        $assignedTo  = (int)$this->input('assigned_to') ?: null;
        $milestoneId = (int)$this->input('milestone_id') ?: null;
        $parentId    = (int)$this->input('parent_task_id') ?: null;
        $startDate   = $this->input('start_date') ?: null;
        $dueDate     = $this->input('due_date') ?: null;
        $estimated   = $this->input('estimated_hours') ?: null;

        if (strlen($title) < 2) {
            $this->json(['error' => 'Task title must be at least 2 characters.'], 422);
            return;
        }

        if (!in_array($status, ['backlog','todo','in_progress','in_review','done'])) $status = 'backlog';
        if (!in_array($priority, ['low','medium','high','critical'])) $priority = 'medium';

        // Validate assignee is a project member
        if ($assignedTo && !$this->projectModel->isMember($projectId, $assignedTo)) {
            $assignedTo = null;
        }

        $taskId = $this->model->create([
            'project_id'     => $projectId,
            'milestone_id'   => $milestoneId,
            'parent_task_id' => $parentId,
            'title'          => $title,
            'description'    => $desc ?: null,
            'status'         => $status,
            'priority'       => $priority,
            'assigned_to'    => $assignedTo,
            'created_by'     => $user['id'],
            'start_date'     => $startDate,
            'due_date'       => $dueDate,
            'estimated_hours'=> $estimated ? (float)$estimated : null,
        ]);

        // Handle labels
        $labelIds = $this->input('label_ids', '');
        if ($labelIds) {
            $ids = array_filter(array_map('intval', explode(',', $labelIds)));
            $this->model->setLabels($taskId, $ids);
        }

        // Notify assignee
        if ($assignedTo && $assignedTo !== $user['id']) {
            createNotification(
                $assignedTo, 'task_assigned',
                'Task Assigned',
                "{$user['name']} assigned you to \"{$title}\"",
                "/tasks/{$taskId}"
            );
        }

        logActivity($user['id'], 'task_created',
            "{$user['name']} created task \"{$title}\"",
            $project['workspace_id'], $projectId, $taskId
        );

        $task = $this->model->findWithDetails($taskId);
        $task['labels'] = $this->model->getLabels($taskId);

        $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
                  || isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json');

        if ($isAjax || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            $this->json(['success' => true, 'task' => $task]);
        } else {
            flash('success', "Task \"{$title}\" created.");
            $this->redirect("/projects/{$projectId}/board");
        }
    }

    public function show(array $params): void
    {
        $user = $this->requireAuth();
        $task = $this->authorizeTask((int)$params['id'], $user);

        $commentModel   = new Comment();
        $attachModel    = new Attachment();
        $activityModel  = new Activity();
        $labelModel     = new Label();
        $milestoneModel = new Milestone();
        $notifModel     = new Notification();

        $comments    = $commentModel->getForTask($task['id']);
        $attachments = $attachModel->getForTask($task['id']);
        $activities  = $activityModel->getForTask($task['id']);
        $labels      = $this->model->getLabels($task['id']);
        $subtasks    = $this->model->getSubtasks($task['id']);
        $dependencies= $this->model->getDependencies($task['id']);
        $allLabels   = $labelModel->getForProject($task['project_id']);
        $members     = $this->projectModel->getMembers($task['project_id']);
        $milestones  = $milestoneModel->getForProject($task['project_id']);
        $allTasks    = $this->model->getForProject($task['project_id']);

        $this->view('tasks.show', [
            'user'         => $user,
            'task'         => $task,
            'comments'     => $comments,
            'attachments'  => $attachments,
            'activities'   => $activities,
            'labels'       => $labels,
            'subtasks'     => $subtasks,
            'dependencies' => $dependencies,
            'allLabels'    => $allLabels,
            'members'      => $members,
            'milestones'   => $milestones,
            'allTasks'     => $allTasks,
            'unreadNotifs' => $notifModel->getUnreadCount($user['id']),
            'flash'        => flash(),
        ]);
    }

    public function edit(array $params): void
    {
        $this->validateCsrf();
        $user = $this->requireAuth();
        $task = $this->authorizeTask((int)$params['id'], $user);

        $title       = trim($this->input('title', $task['title']));
        $desc        = trim($this->input('description', ''));
        $status      = $this->input('status', $task['status']);
        $priority    = $this->input('priority', $task['priority']);
        $assignedTo  = $this->input('assigned_to') !== '' ? (int)$this->input('assigned_to') ?: null : null;
        $milestoneId = (int)$this->input('milestone_id') ?: null;
        $startDate   = $this->input('start_date') ?: null;
        $dueDate     = $this->input('due_date') ?: null;
        $estimated   = $this->input('estimated_hours') ?: null;
        $actual      = $this->input('actual_hours') ?: null;
        $labelIds    = array_filter(array_map('intval', explode(',', $this->input('label_ids', ''))));

        $oldStatus   = $task['status'];
        $oldAssignee = $task['assigned_to'];

        $this->model->update($task['id'], [
            'title'           => $title,
            'description'     => $desc ?: null,
            'status'          => $status,
            'priority'        => $priority,
            'assigned_to'     => $assignedTo,
            'milestone_id'    => $milestoneId,
            'start_date'      => $startDate,
            'due_date'        => $dueDate,
            'estimated_hours' => $estimated ? (float)$estimated : null,
            'actual_hours'    => $actual ? (float)$actual : null,
        ]);

        $this->model->setLabels($task['id'], $labelIds);

        // Activity and notifications
        if ($oldStatus !== $status) {
            logActivity($user['id'], 'task_status',
                "{$user['name']} changed status of \"{$title}\" from {$oldStatus} to {$status}",
                $task['workspace_id'], $task['project_id'], $task['id']
            );
            if ($task['created_by'] != $user['id']) {
                createNotification(
                    $task['created_by'], 'status_changed',
                    'Task Status Updated',
                    "Task \"{$title}\" was moved to " . ucfirst(str_replace('_',' ',$status)),
                    "/tasks/{$task['id']}"
                );
            }
        }

        if ($assignedTo && $assignedTo !== $oldAssignee && $assignedTo !== $user['id']) {
            createNotification(
                $assignedTo, 'task_assigned',
                'Task Assigned',
                "{$user['name']} assigned you to \"{$title}\"",
                "/tasks/{$task['id']}"
            );
        }

        logActivity($user['id'], 'task_updated',
            "{$user['name']} updated task \"{$title}\"",
            $task['workspace_id'], $task['project_id'], $task['id']
        );

        $isAjax = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
        if ($isAjax) {
            $this->json(['success' => true, 'task' => $this->model->findWithDetails($task['id'])]);
        } else {
            flash('success', 'Task updated successfully!');
            $this->redirect("/tasks/{$task['id']}");
        }
    }

    public function delete(array $params): void
    {
        $this->validateCsrf();
        $user = $this->requireAuth();
        $task = $this->authorizeTask((int)$params['id'], $user);
        $role = $this->projectModel->getMemberRole($task['project_id'], $user['id']);

        if (!in_array($role, ['manager']) && $user['role'] !== 'super_admin' && $task['created_by'] != $user['id']) {
            http_response_code(403); include BASE_PATH . '/app/views/errors/403.php'; exit;
        }

        $projectId = $task['project_id'];
        $this->model->delete($task['id']);

        flash('success', "Task \"{$task['title']}\" deleted.");
        $this->redirect("/projects/{$projectId}/board");
    }

    public function updateStatus(array $params): void
    {
        $this->validateCsrf();
        $user   = $this->requireAuth();
        $task   = $this->authorizeTask((int)$params['id'], $user);
        $status = $this->input('status', '');

        if (!in_array($status, ['backlog','todo','in_progress','in_review','done'])) {
            $this->json(['error' => 'Invalid status'], 422);
            return;
        }

        $oldStatus = $task['status'];
        $this->model->update($task['id'], ['status' => $status]);

        if ($oldStatus !== $status) {
            logActivity($user['id'], 'task_status',
                "{$user['name']} moved \"{$task['title']}\" from {$oldStatus} to {$status}",
                $task['workspace_id'], $task['project_id'], $task['id']
            );
        }

        $this->json(['success' => true]);
    }

    public function move(array $params): void
    {
        $user     = $this->requireAuth();
        $task     = $this->authorizeTask((int)$params['id'], $user);
        $status   = $this->input('status', '');
        $position = (int)$this->input('position', 0);

        if (!in_array($status, ['backlog','todo','in_progress','in_review','done'])) {
            $this->json(['error' => 'Invalid status'], 422);
            return;
        }

        $oldStatus = $task['status'];
        $this->model->move($task['id'], $status, $position);

        if ($oldStatus !== $status) {
            logActivity($user['id'], 'task_status',
                "{$user['name']} moved \"{$task['title']}\" to " . ucfirst(str_replace('_',' ',$status)),
                $task['workspace_id'], $task['project_id'], $task['id']
            );
        }

        $this->json(['success' => true]);
    }
}

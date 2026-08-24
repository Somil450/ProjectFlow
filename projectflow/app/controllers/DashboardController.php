<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use App\Models\Task;
use App\Models\Project;
use App\Models\Notification;
use App\Models\Activity;
use App\Models\Workspace;

class DashboardController extends Controller
{
    public function index(array $params): void
    {
        $user        = $this->requireAuth();
        $taskModel   = new Task();
        $projectModel= new Project();
        $notifModel  = new Notification();
        $wsModel     = new Workspace();
        $db          = \Core\Database::getInstance();

        // ── Stats ──────────────────────────────────────────
        $myTasks        = $taskModel->getAssignedTo($user['id']);
        $overdueTasks   = $taskModel->getOverdue($user['id']);
        $upcomingTasks  = $taskModel->getUpcomingDeadlines($user['id'], 7);
        $myProjects     = $projectModel->getForUser($user['id']);
        $notifications  = $notifModel->getForUser($user['id'], 5);
        $unreadNotifs   = $notifModel->getUnreadCount($user['id']);
        $workspaces     = $wsModel->getForUser($user['id']);

        // ── Dashboard Stats ────────────────────────────────
        $totalProjects    = count($myProjects);
        $activeProjects   = count(array_filter($myProjects, fn($p) => $p['status'] === 'active'));
        $completedProjects= count(array_filter($myProjects, fn($p) => $p['status'] === 'completed'));
        $totalMyTasks     = count($myTasks);
        $overdueCount     = count($overdueTasks);

        // Status counts for chart
        $statusCounts = $taskModel->getStatusCountsForUser($user['id']);

        // Recent activities across projects
        $projectIds = array_column($myProjects, 'id');
        $recentActivities = [];
        if (!empty($projectIds)) {
            $in = implode(',', array_fill(0, count($projectIds), '?'));
            $recentActivities = $db->fetchAll(
                "SELECT a.*, u.name AS user_name, u.avatar AS user_avatar
                 FROM activities a JOIN users u ON u.id = a.user_id
                 WHERE a.project_id IN ({$in})
                 ORDER BY a.created_at DESC LIMIT 15",
                $projectIds
            );
        }

        // Completed tasks over time (last 30 days)
        $completedOverTime = [];
        if (!empty($projectIds)) {
            $in = implode(',', array_fill(0, count($projectIds), '?'));
            $params2 = $projectIds;
            $completedOverTime = $db->fetchAll(
                "SELECT DATE(updated_at) AS date, COUNT(*) AS count
                 FROM tasks
                 WHERE project_id IN ({$in}) AND status = 'done'
                   AND updated_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                 GROUP BY DATE(updated_at) ORDER BY date ASC",
                $params2
            );
        }

        $this->view('dashboard.index', [
            'user'               => $user,
            'myTasks'            => $myTasks,
            'overdueTasks'       => $overdueTasks,
            'upcomingTasks'      => $upcomingTasks,
            'myProjects'         => $myProjects,
            'notifications'      => $notifications,
            'unreadNotifs'       => $unreadNotifs,
            'workspaces'         => $workspaces,
            'totalProjects'      => $totalProjects,
            'activeProjects'     => $activeProjects,
            'completedProjects'  => $completedProjects,
            'totalMyTasks'       => $totalMyTasks,
            'overdueCount'       => $overdueCount,
            'statusCounts'       => $statusCounts,
            'recentActivities'   => $recentActivities,
            'completedOverTime'  => $completedOverTime,
            'flash'              => flash(),
        ]);
    }
}

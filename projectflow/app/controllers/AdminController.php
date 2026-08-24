<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Controller;
use App\Models\User;
use App\Models\Workspace;
use App\Models\Project;
use App\Models\Task;

class AdminController extends Controller
{
    private function requireAdmin(): array
    {
        $user = $this->requireAuth();
        if ($user['role'] !== 'super_admin') {
            http_response_code(403); include BASE_PATH.'/app/views/errors/403.php'; exit;
        }
        return $user;
    }

    public function dashboard(array $params): void
    {
        $user     = $this->requireAdmin();
        $db       = \Core\Database::getInstance();

        $userModel = new User();
        $wsModel   = new Workspace();
        $projModel = new Project();
        $taskModel = new Task();

        $stats = [
            'total_users'       => $userModel->getTotalCount(),
            'active_users'      => $userModel->getActiveCount(),
            'new_this_month'    => $userModel->getNewThisMonth(),
            'total_workspaces'  => $wsModel->getTotalCount(),
            'total_projects'    => $projModel->getTotalCount(),
            'active_projects'   => $projModel->getActiveCount(),
            'completed_projects'=> $projModel->getCompletedCount(),
            'total_tasks'       => $taskModel->getTotalCount(),
            'completed_tasks'   => $taskModel->getCompletedCount(),
            'overdue_tasks'     => $taskModel->getOverdueCount(),
        ];

        $recentUsers = $userModel->getAll(1, 5);

        // Tasks per day last 7 days
        $tasksByDay = $db->fetchAll(
            "SELECT DATE(created_at) AS date, COUNT(*) AS count FROM tasks
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
             GROUP BY DATE(created_at) ORDER BY date ASC"
        );

        $this->view('admin.dashboard',[
            'user'        => $user,
            'stats'       => $stats,
            'recentUsers' => $recentUsers,
            'tasksByDay'  => $tasksByDay,
        ]);
    }

    public function users(array $params): void
    {
        $user      = $this->requireAdmin();
        $page      = max(1, (int)($_GET['page'] ?? 1));
        $search    = trim($_GET['search'] ?? '');
        $userModel = new User();
        $db        = \Core\Database::getInstance();

        $where  = $search ? "WHERE name LIKE ? OR email LIKE ?" : "";
        $qparams= $search ? ['%'.$search.'%', '%'.$search.'%'] : [];

        $total = $db->fetchOne("SELECT COUNT(*) AS cnt FROM users {$where}", $qparams)['cnt'] ?? 0;
        $perPage= 20;
        $offset = ($page-1)*$perPage;

        $users = $db->fetchAll(
            "SELECT id,name,email,role,is_active,avatar,job_title,last_login_at,created_at
             FROM users {$where} ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}",
            $qparams
        );

        $this->view('admin.users',[
            'user'     => $user,
            'users'    => $users,
            'total'    => $total,
            'page'     => $page,
            'perPage'  => $perPage,
            'search'   => $search,
            'flash'    => flash(),
        ]);
    }

    public function toggleUser(array $params): void
    {
        $this->validateCsrf();
        $user      = $this->requireAdmin();
        $targetId  = (int)$params['id'];

        if ($targetId === $user['id']) {
            flash('error','You cannot deactivate yourself.'); $this->redirect('/admin/users'); return;
        }

        $db     = \Core\Database::getInstance();
        $target = $db->fetchOne("SELECT id, is_active FROM users WHERE id = ?", [$targetId]);
        if (!$target) { flash('error','User not found.'); $this->redirect('/admin/users'); return; }

        $newStatus = $target['is_active'] ? 0 : 1;
        $db->execute("UPDATE users SET is_active = ? WHERE id = ?", [$newStatus, $targetId]);
        flash('success', $newStatus ? 'User activated.' : 'User deactivated.');
        $this->redirect('/admin/users');
    }

    public function changeRole(array $params): void
    {
        $this->validateCsrf();
        $user     = $this->requireAdmin();
        $targetId = (int)$params['id'];
        $role     = $this->input('role','member');

        if (!in_array($role,['super_admin','workspace_owner','project_manager','member'])) {
            flash('error','Invalid role.'); $this->redirect('/admin/users'); return;
        }

        $db = \Core\Database::getInstance();
        $db->execute("UPDATE users SET role = ? WHERE id = ?", [$role, $targetId]);
        flash('success','Role updated.');
        $this->redirect('/admin/users');
    }

    public function workspaces(array $params): void
    {
        $user  = $this->requireAdmin();
        $model = new Workspace();
        $workspaces = $model->getAll();

        $this->view('admin.workspaces',[
            'user'       => $user,
            'workspaces' => $workspaces,
            'flash'      => flash(),
        ]);
    }

    public function projects(array $params): void
    {
        $user  = $this->requireAdmin();
        $model = new Project();

        $this->view('admin.projects',[
            'user'     => $user,
            'projects' => $model->getAll(),
            'flash'    => flash(),
        ]);
    }

    public function settings(array $params): void
    {
        $user = $this->requireAdmin();
        $db   = \Core\Database::getInstance();
        $rows = $db->fetchAll("SELECT * FROM settings");
        $settingsMap = [];
        foreach ($rows as $r) $settingsMap[$r['key']] = $r['value'];

        $this->view('admin.settings',[
            'user'     => $user,
            'settings' => $settingsMap,
            'flash'    => flash(),
        ]);
    }

    public function updateSettings(array $params): void
    {
        $this->validateCsrf();
        $user = $this->requireAdmin();
        $db   = \Core\Database::getInstance();

        $allowed = ['app_name','app_tagline','registration_enabled','max_workspaces_per_user'];
        foreach ($allowed as $key) {
            $val = $this->input($key);
            if ($val !== null) {
                $db->execute(
                    "INSERT INTO settings (`key`,`value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value`=?",
                    [$key, $val, $val]
                );
            }
        }

        flash('success','Platform settings updated.');
        $this->redirect('/admin/settings');
    }
}

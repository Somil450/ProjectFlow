<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use App\Models\Workspace;
use App\Models\User;
use App\Models\Notification;

class WorkspaceController extends Controller
{
    private Workspace $model;

    public function __construct()
    {
        $this->model = new Workspace();
    }

    private function authorize(int $workspaceId, array $user, string ...$roles): array
    {
        $ws = $this->model->find($workspaceId);
        if (!$ws) { http_response_code(404); include BASE_PATH . '/app/views/errors/404.php'; exit; }

        if ($user['role'] === 'super_admin') return $ws;

        if (!$this->model->isMember($workspaceId, $user['id'])) {
            http_response_code(403); include BASE_PATH . '/app/views/errors/403.php'; exit;
        }

        if (!empty($roles)) {
            $memberRole = $this->model->getMemberRole($workspaceId, $user['id']);
            if (!in_array($memberRole, $roles) && $ws['owner_id'] != $user['id']) {
                http_response_code(403); include BASE_PATH . '/app/views/errors/403.php'; exit;
            }
        }

        return $ws;
    }

    public function index(array $params): void
    {
        $user       = $this->requireAuth();
        $workspaces = $this->model->getForUser($user['id']);

        if ($user['role'] === 'super_admin') {
            $workspaces = $this->model->getAll();
        }

        $this->view('workspaces.index', [
            'user'       => $user,
            'workspaces' => $workspaces,
            'flash'      => flash(),
        ]);
    }

    public function createForm(array $params): void
    {
        $user = $this->requireAuth();
        $this->view('workspaces.create', ['user' => $user]);
    }

    public function create(array $params): void
    {
        $this->validateCsrf();
        $user = $this->requireAuth();

        $name = trim($this->input('name', ''));
        $desc = trim($this->input('description', ''));

        if (strlen($name) < 3 || strlen($name) > 100) {
            $this->view('workspaces.create', [
                'user'   => $user,
                'error'  => 'Workspace name must be between 3 and 100 characters.',
                'old'    => ['name' => $name, 'description' => $desc],
            ]);
            return;
        }

        // Generate unique slug
        $slug = generateSlug($name);
        $base = $slug;
        $i    = 1;
        while ($this->model->slugExists($slug)) {
            $slug = $base . '-' . $i++;
        }

        $wsId = $this->model->create([
            'name'        => $name,
            'slug'        => $slug,
            'description' => $desc ?: null,
            'owner_id'    => $user['id'],
        ]);

        // Add owner as member
        $this->model->addMember($wsId, $user['id'], 'owner');

        logActivity($user['id'], 'workspace_created',
            "{$user['name']} created workspace \"{$name}\"", $wsId);

        flash('success', "Workspace \"{$name}\" created successfully!");
        $this->redirect("/workspaces/{$wsId}");
    }

    public function show(array $params): void
    {
        $user = $this->requireAuth();
        $ws   = $this->authorize((int)$params['id'], $user);
        $projects = (new \App\Models\Project())->getForWorkspace($ws['id']);
        $members  = $this->model->getMembers($ws['id']);
        $notifModel = new Notification();

        $this->view('workspaces.show', [
            'user'        => $user,
            'workspace'   => $ws,
            'projects'    => $projects,
            'members'     => $members,
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
            'flash'       => flash(),
        ]);
    }

    public function editForm(array $params): void
    {
        $user = $this->requireAuth();
        $ws   = $this->authorize((int)$params['id'], $user, 'owner', 'admin');

        $this->view('workspaces.edit', ['user' => $user, 'workspace' => $ws]);
    }

    public function edit(array $params): void
    {
        $this->validateCsrf();
        $user = $this->requireAuth();
        $ws   = $this->authorize((int)$params['id'], $user, 'owner', 'admin');

        $name = trim($this->input('name', ''));
        $desc = trim($this->input('description', ''));

        if (strlen($name) < 3 || strlen($name) > 100) {
            $this->view('workspaces.edit', [
                'user'      => $user,
                'workspace' => $ws,
                'error'     => 'Workspace name must be between 3 and 100 characters.',
            ]);
            return;
        }

        $slug = generateSlug($name);
        $base = $slug; $i = 1;
        while ($this->model->slugExists($slug, $ws['id'])) {
            $slug = $base . '-' . $i++;
        }

        $this->model->update($ws['id'], [
            'name'        => $name,
            'slug'        => $slug,
            'description' => $desc ?: null,
        ]);

        logActivity($user['id'], 'workspace_updated',
            "{$user['name']} updated workspace \"{$name}\"", $ws['id']);

        flash('success', 'Workspace updated successfully!');
        $this->redirect("/workspaces/{$ws['id']}");
    }

    public function delete(array $params): void
    {
        $this->validateCsrf();
        $user = $this->requireAuth();
        $ws   = $this->authorize((int)$params['id'], $user, 'owner');

        if ($ws['owner_id'] != $user['id'] && $user['role'] !== 'super_admin') {
            http_response_code(403);
            include BASE_PATH . '/app/views/errors/403.php';
            exit;
        }

        $this->model->delete($ws['id']);
        flash('success', "Workspace \"{$ws['name']}\" has been deleted.");
        $this->redirect('/workspaces');
    }

    public function members(array $params): void
    {
        $user    = $this->requireAuth();
        $ws      = $this->authorize((int)$params['id'], $user);
        $members = $this->model->getMembers($ws['id']);

        $this->view('workspaces.members', [
            'user'      => $user,
            'workspace' => $ws,
            'members'   => $members,
            'flash'     => flash(),
        ]);
    }

    public function invite(array $params): void
    {
        $this->validateCsrf();
        $user = $this->requireAuth();
        $ws   = $this->authorize((int)$params['id'], $user, 'owner', 'admin');

        $email = strtolower(trim($this->input('email', '')));
        $role  = $this->input('role', 'member');

        if (!in_array($role, ['admin', 'member'])) $role = 'member';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please provide a valid email address.');
            $this->redirect("/workspaces/{$ws['id']}/members");
            return;
        }

        $invitedUser = (new User())->findByEmail($email);
        if (!$invitedUser) {
            flash('error', 'No user found with that email address.');
            $this->redirect("/workspaces/{$ws['id']}/members");
            return;
        }

        if ($this->model->isMember($ws['id'], $invitedUser['id'])) {
            flash('error', 'User is already a member of this workspace.');
            $this->redirect("/workspaces/{$ws['id']}/members");
            return;
        }

        $this->model->addMember($ws['id'], $invitedUser['id'], $role);

        createNotification(
            $invitedUser['id'], 'workspace',
            'Added to Workspace',
            "{$user['name']} added you to workspace \"{$ws['name']}\"",
            "/workspaces/{$ws['id']}"
        );

        logActivity($user['id'], 'member_added',
            "{$user['name']} added {$invitedUser['name']} to workspace \"{$ws['name']}\"",
            $ws['id']
        );

        flash('success', "Invited {$invitedUser['name']} to workspace successfully.");
        $this->redirect("/workspaces/{$ws['id']}/members");
    }

    public function removeMember(array $params): void
    {
        $this->validateCsrf();
        $user    = $this->requireAuth();
        $ws      = $this->authorize((int)$params['id'], $user, 'owner', 'admin');
        $memberId= (int)$this->input('user_id');

        if ($memberId === $ws['owner_id']) {
            flash('error', 'Cannot remove the workspace owner.');
            $this->redirect("/workspaces/{$ws['id']}/members");
            return;
        }

        $this->model->removeMember($ws['id'], $memberId);
        flash('success', 'Member removed from workspace.');
        $this->redirect("/workspaces/{$ws['id']}/members");
    }

    public function settings(array $params): void
    {
        $user = $this->requireAuth();
        $ws   = $this->authorize((int)$params['id'], $user, 'owner', 'admin');

        $this->view('workspaces.settings', [
            'user'      => $user,
            'workspace' => $ws,
            'flash'     => flash(),
        ]);
    }
}

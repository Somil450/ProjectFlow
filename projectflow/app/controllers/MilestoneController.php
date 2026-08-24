<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Controller;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\Notification;

class MilestoneController extends Controller
{
    public function index(array $params): void
    {
        $user         = $this->requireAuth();
        $projectModel = new Project();
        $project      = $projectModel->findWithDetails((int)$params['id']);
        if (!$project || !$projectModel->canAccess($project['id'],$user['id'])) {
            http_response_code(403); include BASE_PATH.'/app/views/errors/403.php'; exit;
        }
        $model      = new Milestone();
        $milestones = $model->getForProject($project['id']);
        $notifModel = new Notification();

        $this->view('milestones.index',[
            'user'        => $user,
            'project'     => $project,
            'milestones'  => $milestones,
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
            'flash'       => flash(),
        ]);
    }

    public function create(array $params): void
    {
        $this->validateCsrf();
        $user         = $this->requireAuth();
        $projectModel = new Project();
        $project      = $projectModel->findWithDetails((int)$params['id']);
        if (!$project || !$projectModel->canAccess($project['id'],$user['id'])) {
            $this->json(['error'=>'Access denied'],403); return;
        }
        $role = $projectModel->getMemberRole($project['id'],$user['id']);
        if ($role !== 'manager' && $user['role'] !== 'super_admin') {
            $this->json(['error'=>'Permission denied'],403); return;
        }

        $name = trim($this->input('name',''));
        if (strlen($name) < 2) { flash('error','Milestone name required.'); $this->redirect("/projects/{$project['id']}/milestones"); return; }

        $model = new Milestone();
        $id    = $model->create([
            'project_id'  => $project['id'],
            'name'        => $name,
            'description' => $this->input('description','') ?: null,
            'start_date'  => $this->input('start_date') ?: null,
            'due_date'    => $this->input('due_date')   ?: null,
            'status'      => 'open',
        ]);

        logActivity($user['id'],'milestone_created',
            "{$user['name']} created milestone \"{$name}\"",
            $project['workspace_id'],$project['id']
        );

        flash('success',"Milestone \"{$name}\" created.");
        $this->redirect("/projects/{$project['id']}/milestones");
    }

    public function edit(array $params): void
    {
        $this->validateCsrf();
        $user  = $this->requireAuth();
        $model = new Milestone();
        $ms    = $model->find((int)$params['id']);
        if (!$ms) { $this->json(['error'=>'Not found'],404); return; }

        $projectModel = new Project();
        $role = $projectModel->getMemberRole($ms['project_id'],$user['id']);
        if ($role !== 'manager' && $user['role'] !== 'super_admin') {
            $this->json(['error'=>'Permission denied'],403); return;
        }

        $model->update($ms['id'],[
            'name'        => trim($this->input('name',$ms['name'])),
            'description' => $this->input('description','') ?: null,
            'start_date'  => $this->input('start_date') ?: null,
            'due_date'    => $this->input('due_date')   ?: null,
            'status'      => $this->input('status',$ms['status']),
        ]);

        flash('success','Milestone updated.');
        $this->redirect("/projects/{$ms['project_id']}/milestones");
    }

    public function delete(array $params): void
    {
        $this->validateCsrf();
        $user  = $this->requireAuth();
        $model = new Milestone();
        $ms    = $model->find((int)$params['id']);
        if (!$ms) { $this->json(['error'=>'Not found'],404); return; }

        $projectModel = new Project();
        $role = $projectModel->getMemberRole($ms['project_id'],$user['id']);
        if ($role !== 'manager' && $user['role'] !== 'super_admin') {
            $this->json(['error'=>'Permission denied'],403); return;
        }

        $model->delete($ms['id']);
        flash('success','Milestone deleted.');
        $this->redirect("/projects/{$ms['project_id']}/milestones");
    }
}

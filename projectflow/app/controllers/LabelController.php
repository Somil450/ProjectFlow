<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Controller;
use App\Models\Label;
use App\Models\Project;
use App\Models\Notification;

class LabelController extends Controller
{
    public function index(array $params): void
    {
        $user         = $this->requireAuth();
        $projectModel = new Project();
        $project      = $projectModel->findWithDetails((int)$params['id']);
        if (!$project || !$projectModel->canAccess($project['id'],$user['id'])) {
            http_response_code(403); include BASE_PATH.'/app/views/errors/403.php'; exit;
        }
        $model      = new Label();
        $labels     = $model->getForProject($project['id']);
        $notifModel = new Notification();

        $this->view('labels.index',[
            'user'        => $user,
            'project'     => $project,
            'labels'      => $labels,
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

        $name  = trim($this->input('name',''));
        $color = $this->input('color','#6366f1');

        if (strlen($name) < 1 || strlen($name) > 60) {
            flash('error','Label name required (max 60 chars).');
            $this->redirect("/projects/{$project['id']}/labels");
            return;
        }
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) $color = '#6366f1';

        $model = new Label();
        $model->create(['project_id'=>$project['id'],'name'=>$name,'color'=>$color]);

        flash('success',"Label \"{$name}\" created.");
        $this->redirect("/projects/{$project['id']}/labels");
    }

    public function edit(array $params): void
    {
        $this->validateCsrf();
        $user  = $this->requireAuth();
        $model = new Label();
        $label = $model->find((int)$params['id']);
        if (!$label) { $this->json(['error'=>'Not found'],404); return; }

        $projectModel = new Project();
        if (!$projectModel->canAccess($label['project_id'],$user['id'])) {
            $this->json(['error'=>'Forbidden'],403); return;
        }

        $name  = trim($this->input('name',$label['name']));
        $color = $this->input('color',$label['color']);
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) $color = $label['color'];

        $model->update($label['id'],['name'=>$name,'color'=>$color]);
        flash('success','Label updated.');
        $this->redirect("/projects/{$label['project_id']}/labels");
    }

    public function delete(array $params): void
    {
        $this->validateCsrf();
        $user  = $this->requireAuth();
        $model = new Label();
        $label = $model->find((int)$params['id']);
        if (!$label) { $this->json(['error'=>'Not found'],404); return; }

        $projectModel = new Project();
        $role = $projectModel->getMemberRole($label['project_id'],$user['id']);
        if ($role !== 'manager' && $user['role'] !== 'super_admin') {
            $this->json(['error'=>'Forbidden'],403); return;
        }

        $model->delete($label['id']);
        flash('success','Label deleted.');
        $this->redirect("/projects/{$label['project_id']}/labels");
    }
}

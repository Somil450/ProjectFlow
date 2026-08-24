<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Controller;
use App\Models\User;
use App\Models\Task;
use App\Models\Activity;
use App\Models\Notification;

class ProfileController extends Controller
{
    public function show(array $params): void
    {
        $user       = $this->requireAuth();
        $userModel  = new User();
        $fullUser   = $userModel->find($user['id']);
        $taskModel  = new Task();
        $actModel   = new Activity();
        $notifModel = new Notification();

        $myTasks    = $taskModel->getAssignedTo($user['id']);
        $activities = $actModel->getRecent($user['id'],10);

        $this->view('profile.show',[
            'user'        => $user,
            'profile'     => $fullUser,
            'myTasks'     => $myTasks,
            'activities'  => $activities,
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
            'flash'       => flash(),
        ]);
    }

    public function editForm(array $params): void
    {
        $user      = $this->requireAuth();
        $userModel = new User();
        $profile   = $userModel->find($user['id']);
        $notifModel= new Notification();

        $this->view('profile.edit',[
            'user'        => $user,
            'profile'     => $profile,
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
            'flash'       => flash(),
        ]);
    }

    public function edit(array $params): void
    {
        $this->validateCsrf();
        $user      = $this->requireAuth();
        $name      = trim($this->input('name',''));
        $bio       = trim($this->input('bio',''));
        $jobTitle  = trim($this->input('job_title',''));
        $timezone  = trim($this->input('timezone','UTC'));

        if (strlen($name) < 2 || strlen($name) > 100) {
            flash('error','Name must be 2-100 characters.');
            $this->redirect('/profile/edit'); return;
        }

        $userModel = new User();
        $userModel->update($user['id'],[
            'name'      => $name,
            'bio'       => $bio ?: null,
            'job_title' => $jobTitle ?: null,
            'timezone'  => $timezone,
        ]);

        // Refresh session
        $_SESSION['user']['name'] = $name;
        flash('success','Profile updated successfully!');
        $this->redirect('/profile');
    }

    public function changePassword(array $params): void
    {
        $this->validateCsrf();
        $user       = $this->requireAuth();
        $current    = $this->input('current_password','');
        $new        = $this->input('new_password','');
        $confirm    = $this->input('new_password_confirmation','');

        $userModel  = new User();
        $fullUser   = $userModel->find($user['id']);

        if (!password_verify($current, $fullUser['password'])) {
            flash('error','Current password is incorrect.'); $this->redirect('/profile/edit'); return;
        }
        if (strlen($new) < 8) {
            flash('error','New password must be at least 8 characters.'); $this->redirect('/profile/edit'); return;
        }
        if ($new !== $confirm) {
            flash('error','Passwords do not match.'); $this->redirect('/profile/edit'); return;
        }

        $userModel->update($user['id'],['password'=>password_hash($new,PASSWORD_BCRYPT,['cost'=>12])]);
        flash('success','Password changed successfully!');
        $this->redirect('/profile');
    }

    public function uploadAvatar(array $params): void
    {
        $this->validateCsrf();
        $user = $this->requireAuth();

        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            flash('error','Upload failed.'); $this->redirect('/profile/edit'); return;
        }

        $file     = $_FILES['avatar'];
        $finfo    = new \finfo(FILEINFO_MIME_TYPE);
        $mime     = $finfo->file($file['tmp_name']);

        if (!in_array($mime,['image/jpeg','image/png','image/gif','image/webp'])) {
            flash('error','Only image files are allowed.'); $this->redirect('/profile/edit'); return;
        }
        if ($file['size'] > 2*1024*1024) {
            flash('error','Avatar must be under 2MB.'); $this->redirect('/profile/edit'); return;
        }

        $ext  = strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
        $name = 'avatar_'.$user['id'].'_'.time().'.'.$ext;
        $dir  = BASE_PATH.'/storage/uploads/avatars/';
        move_uploaded_file($file['tmp_name'], $dir.$name);

        $userModel = new User();
        $userModel->update($user['id'],['avatar'=>$name]);
        $_SESSION['user']['avatar'] = $name;

        flash('success','Avatar updated!');
        $this->redirect('/profile');
    }
}

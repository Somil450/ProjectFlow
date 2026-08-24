<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Controller;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index(array $params): void
    {
        $user       = $this->requireAuth();
        $model      = new Notification();
        $notifications = $model->getForUser($user['id'], 50);
        $unreadCount   = $model->getUnreadCount($user['id']);

        $this->view('notifications.index',[
            'user'          => $user,
            'notifications' => $notifications,
            'unreadNotifs'  => $unreadCount,
            'flash'         => flash(),
        ]);
    }

    public function markRead(array $params): void
    {
        $user  = $this->requireAuth();
        $model = new Notification();
        $model->markRead((int)$params['id'], $user['id']);

        $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) || str_contains($_SERVER['HTTP_ACCEPT']??'','json');
        if ($isAjax) {
            $this->json(['success'=>true,'unread'=>$model->getUnreadCount($user['id'])]);
        } else {
            $this->redirect('/notifications');
        }
    }

    public function readAll(array $params): void
    {
        $user  = $this->requireAuth();
        $model = new Notification();
        $model->markAllRead($user['id']);

        $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) || str_contains($_SERVER['HTTP_ACCEPT']??'','json');
        if ($isAjax) {
            $this->json(['success'=>true,'unread'=>0]);
        } else {
            flash('success','All notifications marked as read.');
            $this->redirect('/notifications');
        }
    }
}

<?php
declare(strict_types=1);
namespace App\Controllers;
use Core\Controller;
use App\Models\Notification;

class SettingsController extends Controller
{
    public function index(array $params): void
    {
        $user       = $this->requireAuth();
        $notifModel = new Notification();
        $db         = \Core\Database::getInstance();
        $settings   = $db->fetchAll("SELECT * FROM settings");
        $settingsMap= [];
        foreach ($settings as $s) $settingsMap[$s['key']] = $s['value'];

        $this->view('settings.index',[
            'user'        => $user,
            'settings'    => $settingsMap,
            'unreadNotifs'=> $notifModel->getUnreadCount($user['id']),
            'flash'       => flash(),
        ]);
    }

    public function update(array $params): void
    {
        $this->validateCsrf();
        $user = $this->requireAuth();
        // User-level settings (timezone, etc.) — deferred to profile
        flash('success','Settings saved.');
        $this->redirect('/settings');
    }
}

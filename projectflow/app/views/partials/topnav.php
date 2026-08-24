<?php
$authUser = $user ?? auth();
$unread   = $unreadNotifs ?? 0;

// Get recent notifications for dropdown
$recentNotifs = [];
if ($authUser) {
    try {
        $db = \Core\Database::getInstance();
        $recentNotifs = $db->fetchAll(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5",
            [$authUser['id']]
        );
    } catch(\Exception $e) {}
}
?>
<header class="topnav">

  <!-- Mobile menu toggle -->
  <button onclick="toggleSidebar()" class="btn-icon d-md-none" style="display:flex;">
    <i class="bi bi-list" style="font-size:1.2rem;"></i>
  </button>

  <!-- Search -->
  <form class="topnav-search" action="/search" method="GET">
    <i class="bi bi-search"></i>
    <input type="text" name="q" placeholder="Search tasks, projects... (Ctrl+K)"
           value="<?= e($_GET['q'] ?? '') ?>" autocomplete="off">
  </form>

  <div class="topnav-actions">
    <!-- New Task Quick button -->
    <a href="/projects" class="btn btn-primary btn-sm" style="gap:5px;">
      <i class="bi bi-plus-lg"></i>
      <span class="d-none d-lg-inline">New</span>
    </a>

    <!-- Notifications -->
    <div style="position:relative;">
      <button class="btn-icon" id="notif-bell" data-notif-trigger title="Notifications">
        <i class="bi bi-bell"></i>
        <?php if ($unread > 0): ?>
        <span class="notif-badge"><?= min($unread, 99) ?></span>
        <?php endif; ?>
      </button>

      <!-- Notification Dropdown -->
      <div class="notif-dropdown" id="notif-dropdown">
        <div class="notif-header">
          <span>Notifications <?php if($unread>0): ?><span class="badge badge-danger"><?= $unread ?></span><?php endif; ?></span>
          <button onclick="markAllNotifsRead()" class="btn btn-xs btn-secondary">Mark all read</button>
        </div>
        <div class="notif-list">
          <?php if (empty($recentNotifs)): ?>
          <div class="empty-state" style="padding:30px 16px;">
            <i class="bi bi-bell-slash empty-state-icon" style="font-size:2rem;"></i>
            <div class="empty-state-title">No notifications</div>
          </div>
          <?php else: ?>
          <?php foreach ($recentNotifs as $notif): ?>
          <div class="notif-item <?= $notif['is_read'] ? '' : 'unread' ?>"
               onclick="markNotifRead(<?= $notif['id'] ?>, '<?= e($notif['link'] ?? '/notifications') ?>')">
            <div class="notif-icon">
              <i class="bi <?= match($notif['type']) {
                'task_assigned' => 'bi-person-check',
                'comment'       => 'bi-chat',
                'status_changed'=> 'bi-arrow-repeat',
                'project_added' => 'bi-folder-plus',
                'workspace'     => 'bi-building',
                default         => 'bi-bell',
              } ?>"></i>
            </div>
            <div>
              <div class="notif-title"><?= e($notif['title']) ?></div>
              <div class="notif-msg"><?= e(truncate($notif['message'], 60)) ?></div>
              <div class="notif-time"><?= timeAgo($notif['created_at']) ?></div>
            </div>
          </div>
          <?php endforeach; ?>
          <?php endif; ?>
        </div>
        <div class="notif-footer">
          <a href="/notifications" class="btn btn-secondary btn-sm btn-block">View all notifications</a>
        </div>
      </div>
    </div>

    <!-- User Avatar + Dropdown -->
    <div style="position:relative;">
      <div class="user-dropdown-trigger" id="user-trigger" data-user-trigger>
        <img src="<?= e(avatarUrl($authUser['avatar'] ?? null, $authUser['name'] ?? 'U')) ?>"
             alt="<?= e($authUser['name'] ?? 'User') ?>"
             class="avatar avatar-sm">
        <span class="fw-600 d-none d-lg-inline" style="font-size:.875rem;"><?= e(explode(' ', $authUser['name'] ?? 'User')[0]) ?></span>
        <i class="bi bi-chevron-down" style="font-size:.7rem;color:var(--text-faint);"></i>
      </div>

      <div class="user-dropdown" id="user-dropdown">
        <div style="padding:10px 14px 8px; border-bottom:1px solid var(--border);">
          <div class="fw-600"><?= e($authUser['name'] ?? '') ?></div>
          <div class="fs-xs text-faint"><?= e($authUser['email'] ?? '') ?></div>
        </div>
        <a href="/profile" class="user-dropdown-item"><i class="bi bi-person"></i> My Profile</a>
        <a href="/settings" class="user-dropdown-item"><i class="bi bi-gear"></i> Settings</a>
        <?php if (($authUser['role'] ?? '') === 'super_admin'): ?>
        <a href="/admin" class="user-dropdown-item"><i class="bi bi-shield-check"></i> Admin Panel</a>
        <?php endif; ?>
        <div class="user-dropdown-divider"></div>
        <a href="/logout" class="user-dropdown-item danger"><i class="bi bi-box-arrow-right"></i> Sign Out</a>
      </div>
    </div>
  </div>
</header>

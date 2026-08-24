<?php $pageTitle = 'Notifications'; ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Notifications</h1>
    <p class="page-subtitle"><?= $unreadNotifs ?> unread</p>
  </div>
  <form method="POST" action="/notifications/read-all">
    <?= csrf_field() ?>
    <button type="submit" class="btn btn-secondary"><i class="bi bi-check2-all"></i> Mark All Read</button>
  </form>
</div>

<div class="card">
  <?php if (empty($notifications)): ?>
  <div class="empty-state">
    <div class="empty-state-icon"><i class="bi bi-bell-slash"></i></div>
    <div class="empty-state-title">No notifications</div>
    <div class="empty-state-text">You're all caught up! We'll notify you when something important happens.</div>
  </div>
  <?php else: ?>
  <div style="display:flex;flex-direction:column;">
    <?php foreach($notifications as $notif): ?>
    <div class="notif-item <?= $notif['is_read'] ? '' : 'unread' ?>" style="border-radius:0;border-bottom:1px solid var(--border);"
         onclick="markNotifRead(<?= $notif['id'] ?>, '<?= e($notif['link'] ?? '') ?>')">
      <div class="notif-icon" style="width:40px;height:40px;">
        <i class="bi <?= match($notif['type']) {
          'task_assigned'  => 'bi-person-check',
          'comment'        => 'bi-chat-left',
          'status_changed' => 'bi-arrow-left-right',
          'project_added'  => 'bi-folder-plus',
          'workspace'      => 'bi-building',
          default          => 'bi-bell',
        } ?>"></i>
      </div>
      <div style="flex:1;">
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
          <strong class="notif-title"><?= e($notif['title']) ?></strong>
          <?php if (!$notif['is_read']): ?>
          <span style="width:8px;height:8px;border-radius:50%;background:var(--primary);flex-shrink:0;"></span>
          <?php endif; ?>
          <span class="notif-time" style="margin-left:auto;"><?= timeAgo($notif['created_at']) ?></span>
        </div>
        <div class="notif-msg"><?= e($notif['message']) ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

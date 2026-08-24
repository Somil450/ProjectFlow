<?php $pageTitle = 'My Profile'; ?>

<div class="page-header">
  <h1 class="page-title">My Profile</h1>
  <a href="/profile/edit" class="btn btn-secondary"><i class="bi bi-pencil"></i> Edit Profile</a>
</div>

<div style="display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start;">

  <!-- Profile Card -->
  <div class="card" style="text-align:center;">
    <div style="position:relative;display:inline-block;margin-bottom:12px;">
      <img src="<?= e(avatarUrl($profile['avatar']??null,$profile['name'])) ?>" class="avatar avatar-xl" alt="">
    </div>
    <h2 style="font-size:1.1rem;font-weight:700;"><?= e($profile['name']) ?></h2>
    <div style="font-size:.85rem;color:var(--text-muted);margin:4px 0;"><?= e($profile['email']) ?></div>
    <div style="margin-top:6px;">
      <span class="badge badge-primary"><?= e(str_replace('_',' ',ucfirst($profile['role']))) ?></span>
    </div>
    <?php if ($profile['job_title']): ?>
    <div style="font-size:.85rem;color:var(--text-muted);margin-top:8px;"><?= e($profile['job_title']) ?></div>
    <?php endif; ?>
    <?php if ($profile['bio']): ?>
    <div style="font-size:.82rem;color:var(--text-faint);margin-top:10px;line-height:1.5;"><?= e($profile['bio']) ?></div>
    <?php endif; ?>

    <div class="divider"></div>

    <div style="display:flex;flex-direction:column;gap:6px;text-align:left;font-size:.82rem;">
      <div style="display:flex;align-items:center;gap:8px;color:var(--text-muted);">
        <i class="bi bi-calendar3"></i> Joined <?= formatDate($profile['created_at'],'M Y') ?>
      </div>
      <?php if ($profile['timezone']): ?>
      <div style="display:flex;align-items:center;gap:8px;color:var(--text-muted);">
        <i class="bi bi-clock"></i> <?= e($profile['timezone']) ?>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Stats + Tasks -->
  <div style="display:flex;flex-direction:column;gap:14px;">
    <div class="stat-cards" style="grid-template-columns:repeat(3,1fr);">
      <div class="stat-card" style="--accent-color:var(--primary)">
        <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-check2-square"></i></div>
        <div class="stat-value"><?= count($myTasks) ?></div><div class="stat-label">Open Tasks</div>
      </div>
      <div class="stat-card" style="--accent-color:var(--success)">
        <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-check2-all"></i></div>
        <div class="stat-value"><?= count(array_filter($myTasks,fn($t)=>$t['status']==='done')) ?></div><div class="stat-label">Completed</div>
      </div>
      <div class="stat-card" style="--accent-color:var(--warning)">
        <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-activity"></i></div>
        <div class="stat-value"><?= count($activities) ?></div><div class="stat-label">Activities</div>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="card">
      <div class="card-header"><span class="card-title"><i class="bi bi-clock-history"></i> Recent Activity</span></div>
      <?php if (empty($activities)): ?>
      <div class="empty-state" style="padding:20px;"><div class="empty-state-title">No recent activity</div></div>
      <?php else: ?>
      <div class="activity-list">
        <?php foreach($activities as $act): ?>
        <div class="activity-item">
          <i class="bi bi-circle-fill" style="font-size:.35rem;color:var(--text-faint);margin-top:7px;"></i>
          <div>
            <div class="activity-text"><?= e($act['description']) ?></div>
            <div class="activity-time"><?= timeAgo($act['created_at']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

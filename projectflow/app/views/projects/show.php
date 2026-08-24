<?php $pageTitle = $project['name']; ?>

<div class="breadcrumb">
  <a href="/workspaces">Workspaces</a>
  <i class="bi bi-chevron-right"></i>
  <a href="/workspaces/<?= $project['workspace_id'] ?>"><?= e($project['workspace_name'] ?? 'Workspace') ?></a>
  <i class="bi bi-chevron-right"></i>
  <a href="/projects">Projects</a>
  <i class="bi bi-chevron-right"></i>
  <span class="breadcrumb-current"><?= e($project['name']) ?></span>
</div>

<!-- Header -->
<div class="page-header">
  <div>
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
      <span class="project-key"><?= e($project['key']) ?></span>
      <span class="badge badge-<?= statusBadge($project['status']) ?>"><?= e(str_replace('_',' ',ucfirst($project['status']))) ?></span>
      <span class="badge badge-<?= priorityBadge($project['priority']) ?>"><?= e(ucfirst($project['priority'])) ?> Priority</span>
    </div>
    <h1 class="page-title"><?= e($project['name']) ?></h1>
    <?php if ($project['description']): ?>
    <p class="page-subtitle"><?= e($project['description']) ?></p>
    <?php endif; ?>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    <a href="/projects/<?= $project['id'] ?>/board" class="btn btn-primary"><i class="bi bi-kanban"></i> Open Board</a>
    <a href="/projects/<?= $project['id'] ?>/tasks" class="btn btn-secondary"><i class="bi bi-list-check"></i> Tasks</a>
    <a href="/projects/<?= $project['id'] ?>/milestones" class="btn btn-secondary"><i class="bi bi-flag"></i> Milestones</a>
    <a href="/projects/<?= $project['id'] ?>/calendar" class="btn btn-secondary"><i class="bi bi-calendar3"></i> Calendar</a>
    <a href="/projects/<?= $project['id'] ?>/analytics" class="btn btn-secondary"><i class="bi bi-bar-chart"></i> Analytics</a>
    <a href="/projects/<?= $project['id'] ?>/members" class="btn btn-secondary"><i class="bi bi-people"></i> Members</a>
    <a href="/projects/<?= $project['id'] ?>/edit" class="btn btn-secondary btn-sm"><i class="bi bi-gear"></i></a>
  </div>
</div>

<!-- Progress bar -->
<div class="card mb-20">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
    <span style="font-size:.85rem;color:var(--text-muted);">Overall Progress</span>
    <span style="font-size:1.1rem;font-weight:700;color:var(--text);"><?= $progress ?>%</span>
  </div>
  <div class="progress" style="height:10px;">
    <div class="progress-bar <?= $progress >= 100 ? 'success' : ($progress < 30 ? 'danger' : '') ?>"
         style="width:<?= $progress ?>%"></div>
  </div>
</div>

<!-- Stats -->
<div class="stat-cards mb-20" style="grid-template-columns:repeat(5,1fr);">
  <div class="stat-card" style="--accent-color:var(--primary)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-list-check"></i></div>
    <div class="stat-value"><?= $stats['total'] ?? 0 ?></div><div class="stat-label">Total Tasks</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--success)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-check2-all"></i></div>
    <div class="stat-value"><?= $stats['done'] ?? 0 ?></div><div class="stat-label">Done</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--info)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-lightning"></i></div>
    <div class="stat-value"><?= $stats['in_progress'] ?? 0 ?></div><div class="stat-label">In Progress</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--danger)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-exclamation-triangle"></i></div>
    <div class="stat-value"><?= $stats['overdue'] ?? 0 ?></div><div class="stat-label">Overdue</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--warning)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-people"></i></div>
    <div class="stat-value"><?= count($members) ?></div><div class="stat-label">Members</div>
  </div>
</div>

<div class="section-grid">
  <!-- Recent Tasks -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-list-check"></i> Recent Tasks</span>
      <a href="/projects/<?= $project['id'] ?>/board" class="btn btn-secondary btn-sm">View Board</a>
    </div>
    <?php if (empty($recentTasks)): ?>
    <div class="empty-state" style="padding:24px;">
      <div class="empty-state-icon"><i class="bi bi-check-circle"></i></div>
      <div class="empty-state-title">No tasks yet</div>
      <a href="/projects/<?= $project['id'] ?>/board" class="btn btn-primary btn-sm">Create Task</a>
    </div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:6px;">
      <?php foreach($recentTasks as $task): ?>
      <a href="/tasks/<?= $task['id'] ?>" style="display:flex;align-items:center;gap:10px;padding:8px 10px;background:var(--bg-card2);border:1px solid var(--border);border-radius:6px;text-decoration:none;transition:all .2s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <span class="priority-dot priority-<?= e($task['priority']) ?>"></span>
        <span style="flex:1;font-size:.85rem;color:var(--text);"><?= e(truncate($task['title'],45)) ?></span>
        <span class="badge badge-<?= statusBadge($task['status']) ?>"><?= e(str_replace('_',' ',ucfirst($task['status']))) ?></span>
        <?php if ($task['assignee_name']): ?>
        <img src="<?= e(avatarUrl($task['assignee_avatar']??null,$task['assignee_name'])) ?>" class="avatar" style="width:22px;height:22px;" alt="">
        <?php endif; ?>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Recent Activity + Members -->
  <div style="display:flex;flex-direction:column;gap:14px;">
    <!-- Members -->
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="bi bi-people"></i> Team (<?= count($members) ?>)</span>
        <a href="/projects/<?= $project['id'] ?>/members" class="btn btn-secondary btn-sm">Manage</a>
      </div>
      <div style="display:flex;flex-direction:column;gap:6px;">
        <?php foreach(array_slice($members,0,5) as $m): ?>
        <div style="display:flex;align-items:center;gap:10px;padding:6px 0;">
          <img src="<?= e(avatarUrl($m['avatar']??null,$m['name'])) ?>" class="avatar avatar-sm" alt="">
          <div style="flex:1;">
            <div style="font-size:.875rem;font-weight:500;"><?= e($m['name']) ?></div>
            <div style="font-size:.73rem;color:var(--text-faint);"><?= e($m['email']) ?></div>
          </div>
          <span class="badge badge-<?= $m['project_role']==='manager'?'primary':'secondary' ?>"><?= e(ucfirst($m['project_role'])) ?></span>
        </div>
        <?php endforeach; ?>
        <?php if (count($members) > 5): ?>
        <a href="/projects/<?= $project['id'] ?>/members" class="btn btn-secondary btn-sm" style="margin-top:4px;">
          +<?= count($members)-5 ?> more members
        </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="bi bi-activity"></i> Activity</span>
      </div>
      <?php if (empty($activities)): ?>
      <div style="font-size:.85rem;color:var(--text-faint);padding:12px 0;">No recent activity</div>
      <?php else: ?>
      <div class="activity-list">
        <?php foreach(array_slice($activities,0,6) as $act): ?>
        <div class="activity-item">
          <i class="bi bi-circle-fill" style="font-size:.35rem;color:var(--text-faint);margin-top:7px;flex-shrink:0;"></i>
          <div>
            <div class="activity-text"><?= e($act['description']) ?></div>
            <div class="activity-time"><?= timeAgo($act['created_at']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Milestones -->
    <?php if (!empty($milestones)): ?>
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="bi bi-flag"></i> Milestones</span>
        <a href="/projects/<?= $project['id'] ?>/milestones" class="btn btn-secondary btn-sm">View all</a>
      </div>
      <div style="display:flex;flex-direction:column;gap:8px;">
        <?php foreach(array_slice($milestones,0,3) as $ms): ?>
        <div style="padding:10px;background:var(--bg-card2);border:1px solid var(--border);border-radius:6px;">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
            <span style="font-size:.875rem;font-weight:600;"><?= e($ms['name']) ?></span>
            <span class="badge badge-<?= $ms['status']==='closed'?'success':'secondary' ?>"><?= e(ucfirst($ms['status'])) ?></span>
          </div>
          <?php if ($ms['due_date']): ?>
          <div style="font-size:.75rem;color:var(--text-faint);"><i class="bi bi-calendar3"></i> <?= formatDate($ms['due_date']) ?></div>
          <?php endif; ?>
          <?php
          $msTotal = (int)($ms['total_tasks'] ?? 0);
          $msDone  = (int)($ms['done_tasks']  ?? 0);
          $msPct   = $msTotal > 0 ? round($msDone/$msTotal*100) : 0;
          ?>
          <div class="progress" style="margin-top:6px;height:4px;">
            <div class="progress-bar" style="width:<?= $msPct ?>%"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

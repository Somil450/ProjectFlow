<?php $pageTitle = $workspace['name']; ?>

<div class="breadcrumb">
  <a href="/workspaces">Workspaces</a>
  <i class="bi bi-chevron-right"></i>
  <span class="breadcrumb-current"><?= e($workspace['name']) ?></span>
</div>

<div class="page-header">
  <div style="display:flex;align-items:center;gap:14px;">
    <div class="ws-avatar" style="width:52px;height:52px;font-size:1.2rem;"><?= strtoupper(substr($workspace['name'],0,2)) ?></div>
    <div>
      <h1 class="page-title"><?= e($workspace['name']) ?></h1>
      <?php if ($workspace['description']): ?>
      <p class="page-subtitle"><?= e($workspace['description']) ?></p>
      <?php endif; ?>
    </div>
  </div>
  <div style="display:flex;gap:8px;">
    <a href="/workspaces/<?= $workspace['id'] ?>/members" class="btn btn-secondary"><i class="bi bi-people"></i> Members (<?= count($members) ?>)</a>
    <a href="/workspaces/<?= $workspace['id'] ?>/settings" class="btn btn-secondary"><i class="bi bi-gear"></i></a>
    <a href="/projects/create" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Project</a>
  </div>
</div>

<!-- Projects Grid -->
<?php if (empty($projects)): ?>
<div class="empty-state">
  <div class="empty-state-icon"><i class="bi bi-folder-x"></i></div>
  <div class="empty-state-title">No projects in this workspace</div>
  <div class="empty-state-text">Create your first project to start collaborating</div>
  <a href="/projects/create" class="btn btn-primary">Create Project</a>
</div>
<?php else: ?>
<div class="projects-grid">
  <?php foreach($projects as $proj):
    $total = (int)($proj['total_tasks'] ?? 0);
    $done  = (int)($proj['done_tasks'] ?? 0);
    $pct   = $total > 0 ? round($done/$total*100) : 0;
  ?>
  <div class="project-card">
    <div class="project-card-header">
      <div>
        <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">
          <span class="project-key"><?= e($proj['key']) ?></span>
          <span class="badge badge-<?= priorityBadge($proj['priority']) ?>"><?= e(ucfirst($proj['priority'])) ?></span>
        </div>
        <div class="project-name"><a href="/projects/<?= $proj['id'] ?>" style="color:inherit;text-decoration:none;"><?= e($proj['name']) ?></a></div>
      </div>
      <span class="badge badge-<?= statusBadge($proj['status']) ?>"><?= e(str_replace('_',' ',ucfirst($proj['status']))) ?></span>
    </div>
    <?php if ($proj['description']): ?>
    <p class="project-desc"><?= e(truncate($proj['description'],70)) ?></p>
    <?php endif; ?>
    <div class="progress"><div class="progress-bar" style="width:<?= $pct ?>%"></div></div>
    <div style="font-size:.73rem;color:var(--text-faint);margin-top:4px;"><?= $done ?>/<?= $total ?> tasks · <?= $pct ?>%</div>
    <div style="display:flex;gap:6px;margin-top:10px;">
      <a href="/projects/<?= $proj['id'] ?>/board" class="btn btn-secondary btn-sm flex-1"><i class="bi bi-kanban"></i> Board</a>
      <a href="/projects/<?= $proj['id'] ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

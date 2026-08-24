<?php $pageTitle = 'Projects'; ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Projects</h1>
    <p class="page-subtitle">Manage all your projects across workspaces</p>
  </div>
  <a href="/projects/create" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> New Project
  </a>
</div>

<!-- Stats Bar -->
<div class="stat-cards mb-20" style="grid-template-columns:repeat(4,1fr);">
  <?php
  $totalP     = count($projects);
  $activeP    = count(array_filter($projects, fn($p) => $p['status'] === 'active'));
  $completedP = count(array_filter($projects, fn($p) => $p['status'] === 'completed'));
  $planningP  = count(array_filter($projects, fn($p) => $p['status'] === 'planning'));
  ?>
  <div class="stat-card" style="--accent-color:var(--primary)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-folder2-open"></i></div>
    <div class="stat-value"><?= $totalP ?></div><div class="stat-label">Total</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--success)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-lightning"></i></div>
    <div class="stat-value"><?= $activeP ?></div><div class="stat-label">Active</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--warning)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-hourglass-split"></i></div>
    <div class="stat-value"><?= $planningP ?></div><div class="stat-label">Planning</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--info)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-trophy"></i></div>
    <div class="stat-value"><?= $completedP ?></div><div class="stat-label">Completed</div>
  </div>
</div>

<!-- Filter bar -->
<div class="card mb-20" style="padding:12px 16px;">
  <form method="GET" action="/projects" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
    <input type="text" name="search" placeholder="Search projects..." class="form-control" style="max-width:260px;"
           value="<?= e($_GET['search'] ?? '') ?>">
    <select name="status" class="form-control" style="max-width:160px;" onchange="this.form.submit()">
      <option value="">All Status</option>
      <?php foreach(['planning','active','on_hold','completed','archived'] as $s): ?>
      <option value="<?= $s ?>" <?= ($_GET['status']??'')===$s?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="priority" class="form-control" style="max-width:160px;" onchange="this.form.submit()">
      <option value="">All Priority</option>
      <?php foreach(['low','medium','high','critical'] as $p): ?>
      <option value="<?= $p ?>" <?= ($_GET['priority']??'')===$p?'selected':'' ?>><?= ucfirst($p) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-secondary btn-sm"><i class="bi bi-search"></i></button>
    <a href="/projects" class="btn btn-secondary btn-sm"><i class="bi bi-x"></i> Clear</a>
  </form>
</div>

<?php
// Apply local filters
$filtered = $projects;
if (!empty($_GET['search'])) {
    $q = strtolower($_GET['search']);
    $filtered = array_filter($filtered, fn($p) => str_contains(strtolower($p['name']),$q));
}
if (!empty($_GET['status'])) {
    $filtered = array_filter($filtered, fn($p) => $p['status'] === $_GET['status']);
}
if (!empty($_GET['priority'])) {
    $filtered = array_filter($filtered, fn($p) => $p['priority'] === $_GET['priority']);
}
?>

<?php if (empty($filtered)): ?>
<div class="empty-state">
  <div class="empty-state-icon"><i class="bi bi-folder-x"></i></div>
  <div class="empty-state-title">No projects found</div>
  <div class="empty-state-text">Create your first project to start managing work</div>
  <a href="/projects/create" class="btn btn-primary">Create Project</a>
</div>
<?php else: ?>
<div class="projects-grid">
  <?php foreach($filtered as $proj):
    $total = (int)($proj['total_tasks'] ?? 0);
    $done  = (int)($proj['done_tasks'] ?? 0);
    $pct   = $total > 0 ? round($done / $total * 100) : 0;
  ?>
  <div class="project-card">
    <div class="project-card-header">
      <div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
          <span class="project-key"><?= e($proj['key']) ?></span>
          <span class="badge badge-<?= priorityBadge($proj['priority']) ?>"><?= e(ucfirst($proj['priority'])) ?></span>
        </div>
        <div class="project-name"><a href="/projects/<?= $proj['id'] ?>" style="color:inherit;text-decoration:none;"><?= e($proj['name']) ?></a></div>
      </div>
      <span class="badge badge-<?= statusBadge($proj['status']) ?>"><?= e(str_replace('_',' ',ucfirst($proj['status']))) ?></span>
    </div>

    <?php if ($proj['description']): ?>
    <p class="project-desc"><?= e(truncate($proj['description'],80)) ?></p>
    <?php endif; ?>

    <div class="progress"><div class="progress-bar" style="width:<?= $pct ?>%"></div></div>
    <div style="display:flex;justify-content:space-between;font-size:.73rem;color:var(--text-faint);margin-top:4px;">
      <span><?= $done ?>/<?= $total ?> tasks completed</span>
      <span><?= $pct ?>%</span>
    </div>

    <div class="project-meta">
      <div class="project-meta-item"><i class="bi bi-people"></i> <?= e($proj['member_count'] ?? 0) ?> members</div>
      <?php if ($proj['due_date']): ?>
      <div class="project-meta-item <?= isOverdue($proj['due_date']) ? 'text-danger' : '' ?>">
        <i class="bi bi-calendar3"></i> <?= formatDate($proj['due_date']) ?>
      </div>
      <?php endif; ?>
      <div class="project-meta-item"><i class="bi bi-person"></i> <?= e($proj['owner_name'] ?? '') ?></div>
    </div>

    <div style="display:flex;gap:6px;margin-top:8px;">
      <a href="/projects/<?= $proj['id'] ?>/board" class="btn btn-secondary btn-sm flex-1 justify-content-center">
        <i class="bi bi-kanban"></i> Board
      </a>
      <a href="/projects/<?= $proj['id'] ?>/tasks" class="btn btn-secondary btn-sm flex-1 justify-content-center">
        <i class="bi bi-list-check"></i> Tasks
      </a>
      <a href="/projects/<?= $proj['id'] ?>" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

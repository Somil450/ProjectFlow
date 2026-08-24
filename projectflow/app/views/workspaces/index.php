<?php $pageTitle = 'Workspaces'; ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Workspaces</h1>
    <p class="page-subtitle">Manage your team workspaces</p>
  </div>
  <a href="/workspaces/create" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Workspace</a>
</div>

<?php if (empty($workspaces)): ?>
<div class="empty-state">
  <div class="empty-state-icon"><i class="bi bi-building"></i></div>
  <div class="empty-state-title">No workspaces yet</div>
  <div class="empty-state-text">Create a workspace to start organizing your team's projects</div>
  <a href="/workspaces/create" class="btn btn-primary">Create Workspace</a>
</div>
<?php else: ?>
<div class="projects-grid">
  <?php foreach($workspaces as $ws): ?>
  <div class="project-card">
    <div class="project-card-header">
      <div style="display:flex;align-items:center;gap:10px;">
        <div class="ws-avatar" style="width:42px;height:42px;font-size:1rem;"><?= strtoupper(substr($ws['name'],0,2)) ?></div>
        <div>
          <div class="project-name"><a href="/workspaces/<?= $ws['id'] ?>" style="color:inherit;text-decoration:none;"><?= e($ws['name']) ?></a></div>
          <div style="font-size:.75rem;color:var(--text-faint);"><?= e($ws['member_count'] ?? 0) ?> members · <?= e($ws['project_count'] ?? 0) ?> projects</div>
        </div>
      </div>
    </div>
    <?php if ($ws['description']): ?>
    <p class="project-desc"><?= e(truncate($ws['description'],80)) ?></p>
    <?php endif; ?>
    <div style="display:flex;gap:6px;margin-top:12px;">
      <a href="/workspaces/<?= $ws['id'] ?>" class="btn btn-secondary btn-sm flex-1 justify-content-center"><i class="bi bi-building"></i> Open</a>
      <a href="/workspaces/<?= $ws['id'] ?>/settings" class="btn btn-secondary btn-sm"><i class="bi bi-gear"></i></a>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

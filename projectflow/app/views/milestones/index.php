<?php $pageTitle = $project['name'] . ' — Milestones'; ?>

<div class="breadcrumb">
  <a href="/projects">Projects</a>
  <i class="bi bi-chevron-right"></i>
  <a href="/projects/<?= $project['id'] ?>"><?= e($project['name']) ?></a>
  <i class="bi bi-chevron-right"></i>
  <span class="breadcrumb-current">Milestones</span>
</div>

<div class="page-header">
  <h1 class="page-title"><i class="bi bi-flag"></i> Milestones</h1>
  <button class="btn btn-primary" onclick="openModal('create-ms-modal')">
    <i class="bi bi-plus-lg"></i> New Milestone
  </button>
</div>

<?php if (empty($milestones)): ?>
<div class="empty-state">
  <div class="empty-state-icon"><i class="bi bi-flag"></i></div>
  <div class="empty-state-title">No milestones yet</div>
  <div class="empty-state-text">Create milestones to track major project phases and deadlines</div>
  <button class="btn btn-primary" onclick="openModal('create-ms-modal')">Create Milestone</button>
</div>
<?php else: ?>
<div style="display:flex;flex-direction:column;gap:14px;">
  <?php foreach($milestones as $ms):
    $total = (int)($ms['total_tasks'] ?? 0);
    $done  = (int)($ms['done_tasks']  ?? 0);
    $pct   = $total > 0 ? round($done/$total*100) : 0;
    $isOverdue = $ms['due_date'] && isOverdue($ms['due_date']) && $ms['status'] !== 'closed';
  ?>
  <div class="card">
    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:12px;">
      <div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
          <i class="bi bi-flag-fill" style="color:<?= $ms['status']==='closed'?'var(--success)':'var(--primary-light)' ?>;"></i>
          <h3 style="font-size:1rem;font-weight:700;"><?= e($ms['name']) ?></h3>
          <span class="badge badge-<?= $ms['status']==='closed'?'success':'secondary' ?>"><?= e(ucfirst($ms['status'])) ?></span>
          <?php if ($isOverdue): ?><span class="badge badge-danger">Overdue</span><?php endif; ?>
        </div>
        <?php if ($ms['description']): ?>
        <p style="font-size:.85rem;color:var(--text-muted);"><?= e($ms['description']) ?></p>
        <?php endif; ?>
        <div style="display:flex;gap:14px;margin-top:6px;font-size:.78rem;color:var(--text-faint);">
          <?php if ($ms['start_date']): ?>
          <span><i class="bi bi-play-circle"></i> <?= formatDate($ms['start_date']) ?></span>
          <?php endif; ?>
          <?php if ($ms['due_date']): ?>
          <span class="<?= $isOverdue?'text-danger':'' ?>"><i class="bi bi-calendar-check"></i> <?= formatDate($ms['due_date']) ?></span>
          <?php endif; ?>
          <span><i class="bi bi-check2-square"></i> <?= $done ?>/<?= $total ?> tasks</span>
        </div>
      </div>
      <div style="display:flex;gap:6px;">
        <button class="btn btn-secondary btn-sm" onclick="openEdit(<?= $ms['id'] ?>)"><i class="bi bi-pencil"></i></button>
        <form method="POST" action="/milestones/<?= $ms['id'] ?>/delete" style="margin:0;">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-danger btn-sm" data-confirm="Delete milestone '<?= e($ms['name']) ?>'?"><i class="bi bi-trash"></i></button>
        </form>
      </div>
    </div>
    <div class="progress"><div class="progress-bar <?= $pct>=100?'success':'' ?>" style="width:<?= $pct ?>%"></div></div>
    <div style="text-align:right;font-size:.75rem;color:var(--text-faint);margin-top:4px;"><?= $pct ?>%</div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Create Milestone Modal -->
<div class="modal-overlay" id="create-ms-modal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title"><i class="bi bi-flag"></i> Create Milestone</span>
      <button class="modal-close" onclick="closeModal('create-ms-modal')"><i class="bi bi-x"></i></button>
    </div>
    <div class="modal-body">
      <form method="POST" action="/projects/<?= $project['id'] ?>/milestones/create" id="ms-form">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label">Name *</label>
          <input type="text" name="name" class="form-control" required placeholder="e.g. Beta Release">
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="2"></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control">
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('create-ms-modal')">Cancel</button>
      <button class="btn btn-primary" onclick="document.getElementById('ms-form').submit()"><i class="bi bi-plus-lg"></i> Create</button>
    </div>
  </div>
</div>

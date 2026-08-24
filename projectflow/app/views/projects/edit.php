<?php $pageTitle = $project['name'] . ' — Settings'; ?>

<div class="breadcrumb">
  <a href="/projects">Projects</a>
  <i class="bi bi-chevron-right"></i>
  <a href="/projects/<?= $project['id'] ?>"><?= e($project['name']) ?></a>
  <i class="bi bi-chevron-right"></i>
  <span class="breadcrumb-current">Settings</span>
</div>

<div class="page-header">
  <h1 class="page-title"><i class="bi bi-gear"></i> Project Settings</h1>
</div>

<div style="max-width:680px;">
  <div class="card mb-20">
    <div class="card-header"><span class="card-title">General Details</span></div>
    <form method="POST" action="/projects/<?= $project['id'] ?>/edit">
      <?= csrf_field() ?>
      
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Project Name *</label>
          <input type="text" name="name" class="form-control" value="<?= e($project['name']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Project Key *</label>
          <input type="text" name="key" class="form-control" value="<?= e($project['key']) ?>" required maxlength="6" style="text-transform:uppercase;">
        </div>
      </div>
      
      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= e($project['description'] ?? '') ?></textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <?php foreach(['planning'=>'Planning','active'=>'Active','on_hold'=>'On Hold','completed'=>'Completed','archived'=>'Archived'] as $v=>$l): ?>
            <option value="<?= $v ?>" <?= $project['status']===$v?'selected':'' ?>><?= $l ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Priority</label>
          <select name="priority" class="form-control">
            <?php foreach(['low'=>'Low','medium'=>'Medium','high'=>'High','critical'=>'Critical'] as $v=>$l): ?>
            <option value="<?= $v ?>" <?= $project['priority']===$v?'selected':'' ?>><?= $l ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Start Date</label>
          <input type="date" name="start_date" class="form-control" value="<?= e($project['start_date'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Due Date</label>
          <input type="date" name="due_date" class="form-control" value="<?= e($project['due_date'] ?? '') ?>">
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;">
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>

  <?php if ($user['id'] === $project['owner_id'] || $user['role'] === 'super_admin'): ?>
  <div class="card" style="border-color:var(--danger);">
    <div class="card-header"><span class="card-title text-danger"><i class="bi bi-exclamation-triangle"></i> Danger Zone</span></div>
    <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:16px;">Once you delete a project, all its tasks, comments, and files will be permanently removed.</p>
    <form method="POST" action="/projects/<?= $project['id'] ?>/delete">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-danger" data-confirm="Are you absolutely sure you want to delete this project?">Delete Project</button>
    </form>
  </div>
  <?php endif; ?>
</div>

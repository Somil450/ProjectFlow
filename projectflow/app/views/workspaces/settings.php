<?php $pageTitle = $workspace['name'] . ' — Settings'; ?>

<div class="breadcrumb">
  <a href="/workspaces">Workspaces</a>
  <i class="bi bi-chevron-right"></i>
  <a href="/workspaces/<?= $workspace['id'] ?>"><?= e($workspace['name']) ?></a>
  <i class="bi bi-chevron-right"></i>
  <span class="breadcrumb-current">Settings</span>
</div>

<div class="page-header">
  <h1 class="page-title"><i class="bi bi-gear"></i> Workspace Settings</h1>
</div>

<div style="max-width:680px;">
  <div class="card mb-20">
    <div class="card-header"><span class="card-title">General Details</span></div>
    <form method="POST" action="/workspaces/<?= $workspace['id'] ?>/edit">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Workspace Name *</label>
        <input type="text" name="name" class="form-control" value="<?= e($workspace['name']) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= e($workspace['description'] ?? '') ?></textarea>
      </div>
      <div style="display:flex;justify-content:flex-end;">
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>

  <?php if ($user['id'] === $workspace['owner_id'] || $user['role'] === 'super_admin'): ?>
  <div class="card" style="border-color:var(--danger);">
    <div class="card-header"><span class="card-title text-danger"><i class="bi bi-exclamation-triangle"></i> Danger Zone</span></div>
    <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:16px;">Once you delete a workspace, there is no going back. Please be certain.</p>
    <form method="POST" action="/workspaces/<?= $workspace['id'] ?>/delete">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-danger" data-confirm="Are you absolutely sure you want to delete this workspace and all its projects?">Delete Workspace</button>
    </form>
  </div>
  <?php endif; ?>
</div>

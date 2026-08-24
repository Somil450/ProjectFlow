<?php $pageTitle = 'Admin — Settings'; ?>

<div class="page-header">
  <h1 class="page-title"><i class="bi bi-gear"></i> Platform Settings</h1>
</div>

<!-- Tabs -->
<div class="tabs mb-20">
  <a href="/admin" class="tab"><i class="bi bi-grid"></i> Overview</a>
  <a href="/admin/users" class="tab"><i class="bi bi-people"></i> Users</a>
  <a href="/admin/workspaces" class="tab"><i class="bi bi-building"></i> Workspaces</a>
  <a href="/admin/projects" class="tab"><i class="bi bi-folder2-open"></i> Projects</a>
  <a href="/admin/settings" class="tab active"><i class="bi bi-gear"></i> Settings</a>
</div>

<div style="max-width:680px;">
  <div class="card">
    <form method="POST" action="/admin/settings">
      <?= csrf_field() ?>

      <div class="form-group">
        <label class="form-label">Application Name</label>
        <input type="text" name="app_name" class="form-control" value="<?= e($settings['app_name'] ?? 'ProjectFlow') ?>">
      </div>

      <div class="form-group">
        <label class="form-label">Tagline</label>
        <input type="text" name="app_tagline" class="form-control" value="<?= e($settings['app_tagline'] ?? 'Modern Project Management') ?>">
      </div>

      <div class="form-group">
        <label class="form-label">User Registration</label>
        <select name="registration_enabled" class="form-control">
          <option value="1" <?= ($settings['registration_enabled']??'1')==='1'?'selected':'' ?>>Enabled</option>
          <option value="0" <?= ($settings['registration_enabled']??'1')==='0'?'selected':'' ?>>Disabled</option>
        </select>
        <div style="font-size:.75rem;color:var(--text-faint);margin-top:4px;">If disabled, only admins can create new accounts</div>
      </div>

      <div class="form-group">
        <label class="form-label">Max Workspaces per User</label>
        <input type="number" name="max_workspaces_per_user" class="form-control" min="1" max="100"
               value="<?= e($settings['max_workspaces_per_user'] ?? '10') ?>">
      </div>

      <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Save Settings</button>
    </form>
  </div>
</div>

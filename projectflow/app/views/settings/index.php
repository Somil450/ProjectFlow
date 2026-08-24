<?php $pageTitle = 'My Settings'; ?>

<div class="page-header">
  <h1 class="page-title"><i class="bi bi-gear"></i> Account Settings</h1>
</div>

<div style="max-width:680px;">
  <div class="card mb-20">
    <div class="card-header"><span class="card-title">Preferences</span></div>
    <form method="POST" action="/settings">
      <?= csrf_field() ?>

      <div class="form-group">
        <label class="form-label">Theme Preference</label>
        <select name="theme" class="form-control">
          <option value="system" <?= ($user['theme']??'system')==='system'?'selected':'' ?>>System Default</option>
          <option value="light" <?= ($user['theme']??'system')==='light'?'selected':'' ?>>Light Theme</option>
          <option value="dark" <?= ($user['theme']??'system')==='dark'?'selected':'' ?>>Dark Theme</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Email Notifications</label>
        <div style="display:flex;flex-direction:column;gap:8px;margin-top:8px;">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" name="notif_task_assign" value="1" checked style="width:16px;height:16px;accent-color:var(--primary);">
            <span style="font-size:.875rem;">When a task is assigned to me</span>
          </label>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" name="notif_task_comment" value="1" checked style="width:16px;height:16px;accent-color:var(--primary);">
            <span style="font-size:.875rem;">When someone comments on my task</span>
          </label>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" name="notif_project_invite" value="1" checked style="width:16px;height:16px;accent-color:var(--primary);">
            <span style="font-size:.875rem;">When I'm invited to a project</span>
          </label>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;">
        <button type="submit" class="btn btn-primary">Save Preferences</button>
      </div>
    </form>
  </div>
</div>

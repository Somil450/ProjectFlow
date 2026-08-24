<?php $pageTitle = 'Create Project'; ?>

<div class="page-header">
  <h1 class="page-title">Create New Project</h1>
</div>

<div style="max-width:680px;">
  <div class="card">

    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <?php foreach($errors as $err): ?><div><i class="bi bi-exclamation-circle"></i> <?= e($err) ?></div><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="/projects/create" novalidate>
      <?= csrf_field() ?>

      <div class="form-group">
        <label class="form-label">Workspace *</label>
        <select name="workspace_id" class="form-control" required>
          <option value="">Select a workspace...</option>
          <?php foreach($workspaces as $ws): ?>
          <option value="<?= $ws['id'] ?>" <?= ($old['workspace_id']??'')==$ws['id']?'selected':'' ?>><?= e($ws['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Project Name *</label>
          <input type="text" name="name" class="form-control" required
                 placeholder="My Awesome Project"
                 value="<?= e($old['name'] ?? '') ?>" id="project-name">
        </div>
        <div class="form-group">
          <label class="form-label">Project Key</label>
          <input type="text" name="key" class="form-control" maxlength="6"
                 placeholder="AUTO" id="project-key" style="text-transform:uppercase;"
                 value="<?= e($old['key'] ?? '') ?>">
          <div style="font-size:.75rem;color:var(--text-faint);margin-top:4px;">Auto-generated from name</div>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"
                  placeholder="What is this project about?"><?= e($old['description'] ?? '') ?></textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="planning" selected>Planning</option>
            <option value="active">Active</option>
            <option value="on_hold">On Hold</option>
            <option value="completed">Completed</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Priority</label>
          <select name="priority" class="form-control">
            <option value="low">Low</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
            <option value="critical">Critical</option>
          </select>
        </div>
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

      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
        <a href="/projects" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Create Project</button>
      </div>
    </form>
  </div>
</div>

<script>
// Auto-generate project key from name
const nameInput = document.getElementById('project-name');
const keyInput  = document.getElementById('project-key');
nameInput.addEventListener('input', () => {
  const words = nameInput.value.trim().toUpperCase().split(/\s+/);
  let key = '';
  if (words.length === 1) key = words[0].substring(0, 3);
  else key = words.slice(0, 4).map(w => w[0] || '').join('');
  keyInput.value = key.substring(0, 6);
});
</script>

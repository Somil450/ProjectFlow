<?php $pageTitle = 'Create Workspace'; ?>

<div class="page-header">
  <h1 class="page-title">Create New Workspace</h1>
  <a href="/workspaces" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div style="max-width:560px;">
  <div class="card">
    <form method="POST" action="/workspaces/create">
      <?= csrf_field() ?>

      <div style="text-align:center;margin-bottom:20px;">
        <div class="ws-avatar" style="width:64px;height:64px;font-size:1.5rem;margin:0 auto;" id="ws-preview">WS</div>
      </div>

      <div class="form-group">
        <label class="form-label">Workspace Name *</label>
        <input type="text" name="name" class="form-control" required
               placeholder="Acme Corporation" value="<?= old('name') ?>" id="ws-name" autofocus>
      </div>

      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"
                  placeholder="What does this workspace do?"><?= old('description') ?></textarea>
      </div>

      <?php if (!empty($error)): ?>
      <div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($error) ?></div>
      <?php endif; ?>

      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
        <a href="/workspaces" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Create Workspace</button>
      </div>
    </form>
  </div>
</div>

<script>
const wsName = document.getElementById('ws-name');
const wsPrev = document.getElementById('ws-preview');
wsName.addEventListener('input', () => {
  const v = wsName.value.trim().toUpperCase();
  wsPrev.textContent = v ? (v.split(/\s+/).length > 1 ? v.split(/\s+/).map(w=>w[0]).join('').substring(0,2) : v.substring(0,2)) : 'WS';
});
</script>

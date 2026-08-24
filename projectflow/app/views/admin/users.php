<?php $pageTitle = 'Admin — Users'; ?>

<div class="page-header">
  <h1 class="page-title"><i class="bi bi-people"></i> User Management</h1>
</div>

<!-- Tabs -->
<div class="tabs mb-20">
  <a href="/admin" class="tab"><i class="bi bi-grid"></i> Overview</a>
  <a href="/admin/users" class="tab active"><i class="bi bi-people"></i> Users</a>
  <a href="/admin/workspaces" class="tab"><i class="bi bi-building"></i> Workspaces</a>
  <a href="/admin/projects" class="tab"><i class="bi bi-folder2-open"></i> Projects</a>
  <a href="/admin/settings" class="tab"><i class="bi bi-gear"></i> Settings</a>
</div>

<!-- Search -->
<div class="card mb-16" style="padding:12px 16px;">
  <form method="GET" action="/admin/users" style="display:flex;gap:10px;align-items:center;">
    <input type="text" name="search" class="form-control" placeholder="Search by name or email..."
           value="<?= e($search) ?>" style="max-width:320px;">
    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search"></i></button>
    <a href="/admin/users" class="btn btn-secondary btn-sm"><i class="bi bi-x"></i></a>
    <div style="margin-left:auto;color:var(--text-faint);font-size:.85rem;"><?= $total ?> users total</div>
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>User</th>
          <th>Role</th>
          <th>Status</th>
          <th>Last Login</th>
          <th>Joined</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($users as $u): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="<?= e(avatarUrl($u['avatar']??null,$u['name'])) ?>" class="avatar avatar-sm" alt="">
              <div>
                <div style="font-weight:600;"><?= e($u['name']) ?></div>
                <div style="font-size:.75rem;color:var(--text-faint);"><?= e($u['email']) ?></div>
              </div>
            </div>
          </td>
          <td>
            <form method="POST" action="/admin/users/<?= $u['id'] ?>/role" style="display:inline;">
              <?= csrf_field() ?>
              <select name="role" onchange="this.form.submit()" class="form-control" style="padding:3px 8px;font-size:.8rem;width:auto;">
                <?php foreach(['super_admin','workspace_owner','project_manager','member'] as $r): ?>
                <option value="<?= $r ?>" <?= $u['role']===$r?'selected':'' ?>><?= e(str_replace('_',' ',ucfirst($r))) ?></option>
                <?php endforeach; ?>
              </select>
            </form>
          </td>
          <td>
            <span class="badge badge-<?= $u['is_active']?'success':'danger' ?>">
              <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
            </span>
          </td>
          <td class="fs-sm text-muted"><?= $u['last_login_at'] ? timeAgo($u['last_login_at']) : 'Never' ?></td>
          <td class="fs-sm text-muted"><?= formatDate($u['created_at'],'M d, Y') ?></td>
          <td>
            <form method="POST" action="/admin/users/<?= $u['id'] ?>/toggle">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-xs <?= $u['is_active']?'btn-danger':'btn-success' ?>">
                <?= $u['is_active'] ? 'Deactivate' : 'Activate' ?>
              </button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <?php if ($total > $perPage): ?>
  <div style="display:flex;justify-content:center;gap:6px;padding:16px;border-top:1px solid var(--border);">
    <?php for($p=1; $p<=ceil($total/$perPage); $p++): ?>
    <a href="/admin/users?page=<?= $p ?>&search=<?= urlencode($search) ?>"
       class="btn btn-sm <?= $page===$p?'btn-primary':'btn-secondary' ?>"><?= $p ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>

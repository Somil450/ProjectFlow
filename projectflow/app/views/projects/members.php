<?php $pageTitle = $project['name'] . ' — Members'; ?>

<div class="breadcrumb">
  <a href="/projects">Projects</a>
  <i class="bi bi-chevron-right"></i>
  <a href="/projects/<?= $project['id'] ?>"><?= e($project['name']) ?></a>
  <i class="bi bi-chevron-right"></i>
  <span class="breadcrumb-current">Members</span>
</div>

<div class="page-header">
  <h1 class="page-title"><i class="bi bi-people"></i> Project Members</h1>
  <button class="btn btn-primary" onclick="openModal('add-member-modal')"><i class="bi bi-person-plus"></i> Add Member</button>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>User</th>
          <th>Role</th>
          <th>Joined</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($members as $m): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="<?= e(avatarUrl($m['avatar']??null,$m['name'])) ?>" class="avatar avatar-sm" alt="">
              <div>
                <div style="font-weight:600;"><?= e($m['name']) ?></div>
                <div style="font-size:.75rem;color:var(--text-faint);"><?= e($m['email']) ?></div>
              </div>
            </div>
          </td>
          <td>
            <form method="POST" action="/projects/<?= $project['id'] ?>/members/role" style="display:inline;">
              <?= csrf_field() ?>
              <input type="hidden" name="user_id" value="<?= $m['id'] ?>">
              <select name="role" onchange="this.form.submit()" class="form-control" style="padding:3px 8px;font-size:.8rem;width:auto;" <?= ($m['id']==$project['owner_id'] || !in_array($userRole,['owner','manager']))?'disabled':'' ?>>
                <option value="owner" <?= $m['role']==='owner'?'selected':'' ?>>Owner</option>
                <option value="manager" <?= $m['role']==='manager'?'selected':'' ?>>Manager</option>
                <option value="member" <?= $m['role']==='member'?'selected':'' ?>>Member</option>
                <option value="viewer" <?= $m['role']==='viewer'?'selected':'' ?>>Viewer</option>
              </select>
            </form>
          </td>
          <td class="text-muted fs-sm"><?= formatDate($m['joined_at'],'M d, Y') ?></td>
          <td>
            <?php if ($m['id'] !== $project['owner_id'] && in_array($userRole, ['owner','manager'])): ?>
            <form method="POST" action="/projects/<?= $project['id'] ?>/members/remove">
              <?= csrf_field() ?>
              <input type="hidden" name="user_id" value="<?= $m['id'] ?>">
              <button type="submit" class="btn btn-xs btn-danger" data-confirm="Remove <?= e($m['name']) ?> from project?">Remove</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="add-member-modal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title"><i class="bi bi-person-plus"></i> Add Project Member</span>
      <button class="modal-close" onclick="closeModal('add-member-modal')"><i class="bi bi-x"></i></button>
    </div>
    <div class="modal-body">
      <form method="POST" action="/projects/<?= $project['id'] ?>/members/add" id="add-member-form">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label">Email Address *</label>
          <input type="email" name="email" class="form-control" required placeholder="User's email">
        </div>
        <div class="form-group">
          <label class="form-label">Role</label>
          <select name="role" class="form-control">
            <option value="member" selected>Member (Can edit tasks)</option>
            <option value="manager">Manager (Can manage project)</option>
            <option value="viewer">Viewer (Read-only)</option>
          </select>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('add-member-modal')">Cancel</button>
      <button class="btn btn-primary" onclick="document.getElementById('add-member-form').submit()">Add Member</button>
    </div>
  </div>
</div>

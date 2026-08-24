<?php $pageTitle = $project['name'] . ' — Tasks'; ?>

<div class="breadcrumb">
  <a href="/projects">Projects</a>
  <i class="bi bi-chevron-right"></i>
  <a href="/projects/<?= $project['id'] ?>"><?= e($project['name']) ?></a>
  <i class="bi bi-chevron-right"></i>
  <span class="breadcrumb-current">Tasks</span>
</div>

<div class="page-header" style="margin-bottom:16px;">
  <h1 class="page-title"><i class="bi bi-list-check"></i> Tasks</h1>
  <div style="display:flex;gap:8px;">
    <a href="/projects/<?= $project['id'] ?>/board" class="btn btn-secondary"><i class="bi bi-kanban"></i> Board View</a>
    <button class="btn btn-primary" onclick="openModal('create-task-modal')"><i class="bi bi-plus-lg"></i> New Task</button>
  </div>
</div>

<div class="card">
  <!-- Filters -->
  <div style="padding:12px 16px;border-bottom:1px solid var(--border);">
    <form method="GET" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
      <input type="text" name="search" placeholder="Search tasks..." class="form-control" style="max-width:200px;" value="<?= e($filters['search'] ?? '') ?>">
      <select name="status" class="form-control" style="max-width:140px;" onchange="this.form.submit()">
        <option value="">All Status</option>
        <?php foreach(['backlog'=>'Backlog','todo'=>'To Do','in_progress'=>'In Progress','in_review'=>'In Review','done'=>'Done'] as $v=>$l): ?>
        <option value="<?= $v ?>" <?= ($filters['status']??'')===$v?'selected':'' ?>><?= $l ?></option>
        <?php endforeach; ?>
      </select>
      <select name="assigned_to" class="form-control" style="max-width:160px;" onchange="this.form.submit()">
        <option value="">All Assignees</option>
        <?php foreach($members as $m): ?>
        <option value="<?= $m['id'] ?>" <?= ($filters['assigned_to']??'')==$m['id']?'selected':'' ?>><?= e($m['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="priority" class="form-control" style="max-width:130px;" onchange="this.form.submit()">
        <option value="">All Priority</option>
        <?php foreach(['low','medium','high','critical'] as $p): ?>
        <option value="<?= $p ?>" <?= ($filters['priority']??'')===$p?'selected':'' ?>><?= ucfirst($p) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-secondary btn-sm"><i class="bi bi-search"></i> Filter</button>
      <a href="/projects/<?= $project['id'] ?>/tasks" class="btn btn-secondary btn-sm"><i class="bi bi-x"></i></a>
    </form>
  </div>

  <?php if (empty($tasks)): ?>
  <div class="empty-state">
    <div class="empty-state-icon"><i class="bi bi-check2-all"></i></div>
    <div class="empty-state-title">No tasks found</div>
    <div class="empty-state-text">No tasks match your filters in this project</div>
  </div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Task</th>
          <th>Status</th>
          <th>Assignee</th>
          <th>Priority</th>
          <th>Due Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($tasks as $t): ?>
        <tr>
          <td>
            <a href="/tasks/<?= $t['id'] ?>" style="font-weight:500;color:var(--text);"><?= e($t['title']) ?></a>
          </td>
          <td><span class="badge badge-<?= statusBadge($t['status']) ?> fs-xs"><?= e(str_replace('_',' ',ucfirst($t['status']))) ?></span></td>
          <td>
            <?php if ($t['assigned_to']): ?>
            <div style="display:flex;align-items:center;gap:6px;">
              <img src="<?= e(avatarUrl($t['assignee_avatar']??null,$t['assignee_name'])) ?>" class="avatar" style="width:20px;height:20px;" alt="">
              <span class="fs-sm"><?= e($t['assignee_name']) ?></span>
            </div>
            <?php else: ?>
            <span class="text-faint fs-sm">Unassigned</span>
            <?php endif; ?>
          </td>
          <td>
            <div style="display:flex;align-items:center;gap:5px;">
              <span class="priority-dot priority-<?= e($t['priority']) ?>"></span>
              <span class="fs-sm"><?= e(ucfirst($t['priority'])) ?></span>
            </div>
          </td>
          <td class="fs-sm <?= ($t['due_date']&&isOverdue($t['due_date']))?'text-danger':'' ?>">
            <?= $t['due_date'] ? formatDate($t['due_date']) : '—' ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<!-- Modal included for task creation -->
<?php include BASE_PATH . '/app/views/projects/board.php'; // The modal is in board.php, or we can just duplicate it here. For simplicity, let's just allow users to go to board to create, or add a simple form ?>

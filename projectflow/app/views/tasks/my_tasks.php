<?php $pageTitle = 'My Tasks'; ?>

<div class="page-header">
  <div>
    <h1 class="page-title">My Tasks</h1>
    <p class="page-subtitle">All tasks assigned to you across projects</p>
  </div>
</div>

<!-- Stats -->
<div class="stat-cards mb-20" style="grid-template-columns:repeat(4,1fr);">
  <div class="stat-card" style="--accent-color:var(--primary)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-list-check"></i></div>
    <div class="stat-value"><?= count($tasks) ?></div><div class="stat-label">Total</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--danger)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-exclamation-triangle"></i></div>
    <div class="stat-value"><?= count($overdue) ?></div><div class="stat-label">Overdue</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--warning)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-clock"></i></div>
    <div class="stat-value"><?= count($upcoming) ?></div><div class="stat-label">Due Soon</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--success)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-check2-all"></i></div>
    <div class="stat-value"><?= count(array_filter($tasks, fn($t) => $t['status']==='done')) ?></div><div class="stat-label">Completed</div>
  </div>
</div>

<!-- Overdue tasks -->
<?php if (!empty($overdue)): ?>
<div class="card mb-16" style="border-left:3px solid var(--danger);">
  <div class="card-header">
    <span class="card-title text-danger"><i class="bi bi-exclamation-triangle"></i> Overdue (<?= count($overdue) ?>)</span>
  </div>
  <div style="display:flex;flex-direction:column;gap:6px;">
    <?php foreach($overdue as $task): ?>
    <a href="/tasks/<?= $task['id'] ?>" class="task-row">
      <?php include __DIR__ . '/../partials/task_row.php'; ?>
    </a>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- All tasks list -->
<div class="card">
  <div class="card-header">
    <span class="card-title"><i class="bi bi-check2-square"></i> All Tasks</span>
    <!-- Filters -->
    <form method="GET" style="display:flex;gap:8px;align-items:center;">
      <select name="status" class="form-control" style="padding:4px 8px;font-size:.8rem;" onchange="this.form.submit()">
        <option value="">All Status</option>
        <?php foreach(['backlog'=>'Backlog','todo'=>'To Do','in_progress'=>'In Progress','in_review'=>'In Review','done'=>'Done'] as $v=>$l): ?>
        <option value="<?= $v ?>" <?= ($filters['status']??'')===$v?'selected':'' ?>><?= $l ?></option>
        <?php endforeach; ?>
      </select>
      <select name="priority" class="form-control" style="padding:4px 8px;font-size:.8rem;" onchange="this.form.submit()">
        <option value="">All Priority</option>
        <?php foreach(['low','medium','high','critical'] as $p): ?>
        <option value="<?= $p ?>" <?= ($filters['priority']??'')===$p?'selected':'' ?>><?= ucfirst($p) ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>

  <?php
  $filtered = $tasks;
  if (!empty($filters['status'])) $filtered = array_filter($filtered, fn($t) => $t['status']===$filters['status']);
  if (!empty($filters['priority'])) $filtered = array_filter($filtered, fn($t) => $t['priority']===$filters['priority']);
  ?>

  <?php if (empty($filtered)): ?>
  <div class="empty-state">
    <div class="empty-state-icon"><i class="bi bi-check-all"></i></div>
    <div class="empty-state-title">No tasks assigned to you</div>
    <div class="empty-state-text">Tasks assigned to you will appear here</div>
  </div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Task</th>
          <th>Project</th>
          <th>Status</th>
          <th>Priority</th>
          <th>Due Date</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($filtered as $task): ?>
        <tr>
          <td>
            <a href="/tasks/<?= $task['id'] ?>" style="color:var(--text);font-weight:500;"><?= e(truncate($task['title'],50)) ?></a>
          </td>
          <td>
            <a href="/projects/<?= $task['project_id'] ?>" class="text-muted fs-sm"><?= e($task['project_name'] ?? '') ?></a>
          </td>
          <td><span class="badge badge-<?= statusBadge($task['status']) ?>"><?= e(str_replace('_',' ',ucfirst($task['status']))) ?></span></td>
          <td>
            <div style="display:flex;align-items:center;gap:5px;">
              <span class="priority-dot priority-<?= e($task['priority']) ?>"></span>
              <span class="fs-sm"><?= e(ucfirst($task['priority'])) ?></span>
            </div>
          </td>
          <td class="fs-sm <?= ($task['due_date']&&isOverdue($task['due_date']))?'text-danger':'' ?>">
            <?= $task['due_date'] ? formatDate($task['due_date']) : '—' ?>
          </td>
          <td><a href="/tasks/<?= $task['id'] ?>" class="btn btn-secondary btn-xs"><i class="bi bi-arrow-right"></i></a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

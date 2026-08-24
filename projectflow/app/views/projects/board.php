<?php $pageTitle = $project['name'] . ' — Board'; $extraScripts = '<script src="/assets/js/kanban.js"></script>'; ?>

<!-- Breadcrumbs -->
<div class="breadcrumb">
  <a href="/projects">Projects</a>
  <i class="bi bi-chevron-right"></i>
  <a href="/projects/<?= $project['id'] ?>"><?= e($project['name']) ?></a>
  <i class="bi bi-chevron-right"></i>
  <span class="breadcrumb-current">Board</span>
</div>

<!-- Header -->
<div class="page-header" style="margin-bottom:16px;">
  <div>
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;">
      <span class="project-key"><?= e($project['key']) ?></span>
      <h1 class="page-title" style="font-size:1.4rem;margin:0;"><?= e($project['name']) ?></h1>
      <span class="badge badge-<?= statusBadge($project['status']) ?>"><?= e(ucfirst($project['status'])) ?></span>
    </div>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    <a href="/projects/<?= $project['id'] ?>/tasks" class="btn btn-secondary btn-sm"><i class="bi bi-list-check"></i> Tasks</a>
    <a href="/projects/<?= $project['id'] ?>/milestones" class="btn btn-secondary btn-sm"><i class="bi bi-flag"></i> Milestones</a>
    <a href="/projects/<?= $project['id'] ?>/calendar" class="btn btn-secondary btn-sm"><i class="bi bi-calendar3"></i> Calendar</a>
    <a href="/projects/<?= $project['id'] ?>/analytics" class="btn btn-secondary btn-sm"><i class="bi bi-bar-chart"></i> Analytics</a>
    <a href="/projects/<?= $project['id'] ?>" class="btn btn-secondary btn-sm"><i class="bi bi-info-circle"></i> Overview</a>
  </div>
</div>

<!-- Filters -->
<div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:16px;padding:12px 16px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-sm);">
  <form id="board-filter-form" method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%;">
    <input type="text" name="search" placeholder="Search tasks..." class="form-control" style="max-width:200px;"
           value="<?= e($filters['search'] ?? '') ?>">
    <select name="assigned_to" class="form-control" style="max-width:160px;" onchange="this.form.submit()">
      <option value="">All Members</option>
      <?php foreach($members as $m): ?>
      <option value="<?= $m['id'] ?>" <?= ($filters['assigned_to']??'')==$m['id']?'selected':'' ?>><?= e($m['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="priority" class="form-control" style="max-width:140px;" onchange="this.form.submit()">
      <option value="">All Priority</option>
      <?php foreach(['low','medium','high','critical'] as $p): ?>
      <option value="<?= $p ?>" <?= ($filters['priority']??'')===$p?'selected':'' ?>><?= ucfirst($p) ?></option>
      <?php endforeach; ?>
    </select>
    <select name="label_id" class="form-control" style="max-width:140px;" onchange="this.form.submit()">
      <option value="">All Labels</option>
      <?php foreach($labels as $lbl): ?>
      <option value="<?= $lbl['id'] ?>" <?= ($filters['label_id']??'')==$lbl['id']?'selected':'' ?>><?= e($lbl['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-secondary btn-sm"><i class="bi bi-search"></i></button>
    <a href="/projects/<?= $project['id'] ?>/board" class="btn btn-secondary btn-sm"><i class="bi bi-x"></i></a>

    <div style="margin-left:auto;">
      <button type="button" onclick="openModal('create-task-modal')" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Add Task
      </button>
    </div>
  </form>
</div>

<!-- Kanban Board -->
<div class="kanban-wrapper">
  <div class="kanban-board" id="kanban-board">
    <?php
    $columns = [
      'backlog'     => ['title'=>'Backlog',      'color'=>'#94a3b8'],
      'todo'        => ['title'=>'To Do',        'color'=>'#f59e0b'],
      'in_progress' => ['title'=>'In Progress',  'color'=>'#6366f1'],
      'in_review'   => ['title'=>'In Review',    'color'=>'#0ea5e9'],
      'done'        => ['title'=>'Done',         'color'=>'#10b981'],
    ];

    foreach ($columns as $statusKey => $col):
      $colTasks = $board[$statusKey] ?? [];
    ?>
    <div class="kanban-column" data-status="<?= $statusKey ?>">
      <div class="kanban-col-header">
        <div class="kanban-col-title">
          <span class="col-indicator" style="background:<?= $col['color'] ?>;"></span>
          <?= e($col['title']) ?>
        </div>
        <span class="col-count"><?= count($colTasks) ?></span>
      </div>

      <div class="kanban-tasks" data-status="<?= $statusKey ?>" id="col-<?= $statusKey ?>">
        <?php foreach($colTasks as $task): ?>
        <div class="task-card" data-task-id="<?= $task['id'] ?>" draggable="true">
          <!-- Priority indicator -->
          <div style="position:absolute;top:0;left:0;width:3px;height:100%;background:<?= match($task['priority']) { 'critical'=>'#ef4444','high'=>'#f59e0b','medium'=>'#6366f1',default=>'#475569' } ?>;border-radius:8px 0 0 8px;"></div>

          <div class="task-card-title" style="padding-left:8px;"><?= e($task['title']) ?></div>

          <!-- Labels -->
          <?php if (!empty($task['labels'])): ?>
          <div class="task-labels" style="padding-left:8px;">
            <?php foreach($task['labels'] as $lbl): ?>
            <span class="task-label" style="background:<?= e($lbl['color']) ?>;"><?= e($lbl['name']) ?></span>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <div class="task-card-footer" style="padding-left:8px;">
            <div class="due-date <?= ($task['due_date'] && isOverdue($task['due_date'])) ? 'overdue' : '' ?>">
              <?php if ($task['due_date']): ?>
              <i class="bi bi-calendar3"></i> <?= formatDate($task['due_date'],'M j') ?>
              <?php endif; ?>
            </div>
            <div style="display:flex;align-items:center;gap:6px;">
              <?php if ($task['assigned_to']): ?>
              <img src="<?= e(avatarUrl($task['assignee_avatar'] ?? null, $task['assignee_name'] ?? '?')) ?>"
                   class="avatar" style="width:22px;height:22px;"
                   title="<?= e($task['assignee_name'] ?? '') ?>" alt="">
              <?php endif; ?>
              <span class="priority-dot priority-<?= e($task['priority']) ?>"></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Quick Add -->
      <button class="quick-add-btn" data-status="<?= $statusKey ?>">
        <i class="bi bi-plus"></i> Add task
      </button>
      <div class="quick-add-form" data-status="<?= $statusKey ?>" data-project-id="<?= $project['id'] ?>">
        <form method="POST" action="/tasks/create">
          <?= csrf_field() ?>
          <input type="hidden" name="project_id" value="<?= $project['id'] ?>">
          <input type="hidden" name="status" value="<?= $statusKey ?>">
          <input type="text" name="title" class="form-control" placeholder="Task title..." style="margin-bottom:6px;" required>
          <div style="display:flex;gap:6px;">
            <button type="submit" class="btn btn-primary btn-sm flex-1">Add</button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="this.closest('.quick-add-form').classList.remove('show')">Cancel</button>
          </div>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Create Task Modal -->
<div class="modal-overlay" id="create-task-modal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title"><i class="bi bi-plus-circle"></i> Create Task</span>
      <button class="modal-close" onclick="closeModal('create-task-modal')"><i class="bi bi-x"></i></button>
    </div>
    <div class="modal-body">
      <form method="POST" action="/tasks/create" id="create-task-form">
        <?= csrf_field() ?>
        <input type="hidden" name="project_id" value="<?= $project['id'] ?>">

        <div class="form-group">
          <label class="form-label">Task Title *</label>
          <input type="text" name="title" class="form-control" placeholder="What needs to be done?" required>
        </div>

        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3" placeholder="Add details..."></textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
              <option value="backlog">Backlog</option>
              <option value="todo">To Do</option>
              <option value="in_progress">In Progress</option>
              <option value="in_review">In Review</option>
              <option value="done">Done</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-control">
              <option value="medium">Medium</option>
              <option value="low">Low</option>
              <option value="high">High</option>
              <option value="critical">Critical</option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Assigned To</label>
            <select name="assigned_to" class="form-control">
              <option value="">Unassigned</option>
              <?php foreach($members as $m): ?>
              <option value="<?= $m['id'] ?>"><?= e($m['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Milestone</label>
            <select name="milestone_id" class="form-control">
              <option value="">No Milestone</option>
              <?php foreach($milestones as $ms): ?>
              <option value="<?= $ms['id'] ?>"><?= e($ms['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Estimated Hours</label>
            <input type="number" name="estimated_hours" class="form-control" step="0.5" min="0" placeholder="0">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Labels</label>
          <div style="display:flex;flex-wrap:wrap;gap:6px;">
            <?php foreach($labels as $lbl): ?>
            <label style="display:flex;align-items:center;gap:5px;cursor:pointer;padding:4px 10px;border:1px solid var(--border);border-radius:99px;font-size:.78rem;" id="lbl-<?= $lbl['id'] ?>">
              <input type="checkbox" name="label_ids[]" value="<?= $lbl['id'] ?>"
                     style="width:12px;height:12px;accent-color:<?= e($lbl['color']) ?>;"
                     onchange="this.closest('label').style.borderColor=this.checked?'<?= e($lbl['color']) ?>':'var(--border)'">
              <span class="task-label" style="background:<?= e($lbl['color']) ?>;padding:1px 6px;"><?= e($lbl['name']) ?></span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('create-task-modal')">Cancel</button>
      <button class="btn btn-primary" onclick="document.getElementById('create-task-form').submit()">
        <i class="bi bi-plus-lg"></i> Create Task
      </button>
    </div>
  </div>
</div>

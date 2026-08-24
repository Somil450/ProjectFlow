<?php $pageTitle = $task['title']; ?>

<div class="breadcrumb">
  <a href="/projects">Projects</a>
  <i class="bi bi-chevron-right"></i>
  <a href="/projects/<?= $task['project_id'] ?>"><?= e($task['project_name'] ?? 'Project') ?></a>
  <i class="bi bi-chevron-right"></i>
  <a href="/projects/<?= $task['project_id'] ?>/board">Board</a>
  <i class="bi bi-chevron-right"></i>
  <span class="breadcrumb-current"><?= e(truncate($task['title'], 40)) ?></span>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;">

  <!-- ── Left Column ──────────────────────────────────────── -->
  <div>

    <!-- Task Header -->
    <div class="card mb-16">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:12px;">
        <div style="flex:1;">
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;flex-wrap:wrap;">
            <span class="badge badge-secondary"><?= e($task['project_key'] ?? '') ?>-<?= $task['id'] ?></span>
            <!-- Status selector -->
            <form method="POST" action="/tasks/<?= $task['id'] ?>/status" style="display:inline;">
              <?= csrf_field() ?>
              <select name="status" onchange="this.form.submit()" class="form-control" style="padding:3px 10px;font-size:.8rem;width:auto;">
                <?php foreach(['backlog'=>'Backlog','todo'=>'To Do','in_progress'=>'In Progress','in_review'=>'In Review','done'=>'Done'] as $val=>$label): ?>
                <option value="<?= $val ?>" <?= $task['status']===$val?'selected':'' ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
            </form>
            <!-- Priority -->
            <span class="badge badge-<?= priorityBadge($task['priority']) ?>">
              <span class="priority-dot priority-<?= e($task['priority']) ?>"></span>
              <?= e(ucfirst($task['priority'])) ?>
            </span>
            <!-- Labels -->
            <?php foreach($labels as $lbl): ?>
            <span class="task-label" style="background:<?= e($lbl['color']) ?>;padding:3px 8px;border-radius:99px;"><?= e($lbl['name']) ?></span>
            <?php endforeach; ?>
          </div>
          <h1 style="font-size:1.3rem;font-weight:700;color:var(--text);line-height:1.3;"><?= e($task['title']) ?></h1>
        </div>

        <!-- Actions dropdown -->
        <div class="dropdown">
          <button class="btn btn-secondary btn-sm" data-dropdown-trigger data-dropdown-target="#task-actions">
            <i class="bi bi-three-dots"></i>
          </button>
          <div class="dropdown-menu end" id="task-actions">
            <a href="#" class="dropdown-item" onclick="openModal('edit-task-modal')"><i class="bi bi-pencil"></i> Edit Task</a>
            <div class="dropdown-divider"></div>
            <form method="POST" action="/tasks/<?= $task['id'] ?>/delete" style="margin:0;">
              <?= csrf_field() ?>
              <button type="submit" class="dropdown-item danger" style="width:100%;background:none;border:none;cursor:pointer;text-align:left;" data-confirm="Are you sure you want to delete this task?">
                <i class="bi bi-trash"></i> Delete Task
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Description -->
      <div style="margin-bottom:16px;">
        <div style="font-size:.78rem;font-weight:600;color:var(--text-faint);text-transform:uppercase;letter-spacing:.05em;margin-bottom:6px;">Description</div>
        <?php if ($task['description']): ?>
        <div style="font-size:.9rem;color:var(--text-muted);line-height:1.7;white-space:pre-wrap;"><?= e($task['description']) ?></div>
        <?php else: ?>
        <div style="font-size:.85rem;color:var(--text-faint);font-style:italic;">No description provided</div>
        <?php endif; ?>
      </div>

      <!-- Subtasks -->
      <?php if (!empty($subtasks)): ?>
      <div style="margin-bottom:16px;">
        <div style="font-size:.78rem;font-weight:600;color:var(--text-faint);text-transform:uppercase;letter-spacing:.05em;margin-bottom:8px;">Subtasks</div>
        <?php
          $totalSub = count($subtasks);
          $doneSub  = count(array_filter($subtasks, fn($s) => $s['status'] === 'done'));
        ?>
        <div class="progress" style="margin-bottom:8px;"><div class="progress-bar" style="width:<?= $totalSub>0?round($doneSub/$totalSub*100):0 ?>%"></div></div>
        <div style="display:flex;flex-direction:column;gap:4px;">
          <?php foreach($subtasks as $st): ?>
          <div style="display:flex;align-items:center;gap:8px;padding:6px 10px;background:var(--bg-card2);border-radius:6px;">
            <span class="priority-dot priority-<?= e($st['priority']) ?>"></span>
            <a href="/tasks/<?= $st['id'] ?>" style="flex:1;font-size:.85rem;color:<?= $st['status']==='done'?'var(--text-faint)':'var(--text)' ?>;<?= $st['status']==='done'?'text-decoration:line-through;':'' ?>;"><?= e($st['title']) ?></a>
            <span class="badge badge-<?= statusBadge($st['status']) ?>"><?= e(str_replace('_',' ',ucfirst($st['status']))) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Comments -->
    <div class="card mb-16">
      <div class="card-header">
        <span class="card-title"><i class="bi bi-chat-left-text"></i> Comments (<?= count($comments) ?>)</span>
      </div>

      <!-- Comment form -->
      <div style="display:flex;gap:10px;margin-bottom:16px;">
        <img src="<?= e(avatarUrl($user['avatar']??null, $user['name'])) ?>" class="avatar avatar-sm" alt="">
        <form method="POST" action="/tasks/<?= $task['id'] ?>/comments" style="flex:1;" id="comment-form">
          <?= csrf_field() ?>
          <textarea name="content" id="comment-input" class="form-control" rows="2"
                    placeholder="Leave a comment..." style="resize:vertical;"></textarea>
          <div style="display:flex;justify-content:flex-end;margin-top:6px;">
            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-send"></i> Comment</button>
          </div>
        </form>
      </div>

      <!-- Comments list -->
      <?php if (empty($comments)): ?>
      <div class="empty-state" style="padding:20px;">
        <div style="font-size:.875rem;color:var(--text-faint);">No comments yet. Start the conversation!</div>
      </div>
      <?php else: ?>
      <div class="activity-list" id="comments-list">
        <?php foreach($comments as $cmt): ?>
        <div class="activity-item" id="comment-<?= $cmt['id'] ?>">
          <img src="<?= e(avatarUrl($cmt['avatar']??null, $cmt['user_name'])) ?>" class="avatar avatar-sm" alt="">
          <div class="activity-content" style="flex:1;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
              <div style="display:flex;align-items:center;gap:8px;">
                <strong style="font-size:.875rem;"><?= e($cmt['user_name']) ?></strong>
                <span class="activity-time"><?= timeAgo($cmt['created_at']) ?></span>
                <?php if ($cmt['is_edited']): ?><span style="font-size:.72rem;color:var(--text-faint);">(edited)</span><?php endif; ?>
              </div>
              <?php if ($cmt['user_id'] == $user['id'] || $user['role'] === 'super_admin'): ?>
              <div style="display:flex;gap:4px;">
                <button class="btn btn-xs btn-secondary" onclick="editComment(<?= $cmt['id'] ?>)">Edit</button>
                <form method="POST" action="/comments/<?= $cmt['id'] ?>/delete" style="display:inline;">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-xs btn-danger" data-confirm="Delete this comment?">Delete</button>
                </form>
              </div>
              <?php endif; ?>
            </div>
            <div class="activity-text" id="comment-text-<?= $cmt['id'] ?>" style="white-space:pre-wrap;"><?= e($cmt['content']) ?></div>
            <div id="comment-edit-<?= $cmt['id'] ?>" style="display:none;">
              <form method="POST" action="/comments/<?= $cmt['id'] ?>/edit">
                <?= csrf_field() ?>
                <textarea name="content" class="form-control" rows="2"><?= e($cmt['content']) ?></textarea>
                <div style="display:flex;gap:6px;margin-top:6px;justify-content:flex-end;">
                  <button type="button" class="btn btn-secondary btn-sm" onclick="cancelEdit(<?= $cmt['id'] ?>)">Cancel</button>
                  <button type="submit" class="btn btn-primary btn-sm">Save</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Attachments -->
    <div class="card mb-16">
      <div class="card-header">
        <span class="card-title"><i class="bi bi-paperclip"></i> Attachments (<?= count($attachments) ?>)</span>
        <label class="btn btn-secondary btn-sm" for="file-upload" style="cursor:pointer;">
          <i class="bi bi-upload"></i> Upload
        </label>
      </div>
      <form id="upload-form" enctype="multipart/form-data" action="/tasks/<?= $task['id'] ?>/attachments" method="POST" style="display:none;">
        <?= csrf_field() ?>
        <input type="file" id="file-upload" name="file" onchange="document.getElementById('upload-form').submit()">
      </form>

      <?php if (empty($attachments)): ?>
      <div style="font-size:.85rem;color:var(--text-faint);text-align:center;padding:16px;">No attachments yet</div>
      <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:6px;">
        <?php foreach($attachments as $att): ?>
        <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;background:var(--bg-card2);border-radius:6px;">
          <i class="bi <?= str_contains($att['mime_type'],'image') ? 'bi-image' : 'bi-file-earmark' ?>" style="color:var(--primary-light);font-size:1.1rem;"></i>
          <div style="flex:1;">
            <div style="font-size:.85rem;font-weight:500;"><?= e($att['original_name']) ?></div>
            <div style="font-size:.73rem;color:var(--text-faint);"><?= formatBytes($att['file_size']) ?> · <?= e($att['user_name'] ?? '') ?> · <?= timeAgo($att['created_at']) ?></div>
          </div>
          <a href="/attachments/<?= $att['id'] ?>/download" class="btn btn-secondary btn-xs"><i class="bi bi-download"></i></a>
          <form method="POST" action="/attachments/<?= $att['id'] ?>/delete" style="margin:0;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-xs btn-danger" data-confirm="Delete this attachment?"><i class="bi bi-trash"></i></button>
          </form>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Activity log -->
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="bi bi-clock-history"></i> Activity</span>
      </div>
      <?php if (empty($activities)): ?>
      <div style="font-size:.85rem;color:var(--text-faint);text-align:center;padding:16px;">No activity recorded</div>
      <?php else: ?>
      <div class="activity-list">
        <?php foreach($activities as $act): ?>
        <div class="activity-item">
          <i class="bi bi-circle-fill" style="font-size:.4rem;color:var(--text-faint);margin-top:6px;"></i>
          <div class="activity-content">
            <div class="activity-text"><?= e($act['description']) ?></div>
            <div class="activity-time"><?= timeAgo($act['created_at']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- ── Right Sidebar ─────────────────────────────────────── -->
  <div style="display:flex;flex-direction:column;gap:14px;">

    <!-- Details Card -->
    <div class="card">
      <div style="font-size:.78rem;font-weight:700;color:var(--text-faint);text-transform:uppercase;letter-spacing:.06em;margin-bottom:12px;">Task Details</div>

      <!-- Assignee -->
      <div style="margin-bottom:12px;">
        <div style="font-size:.75rem;color:var(--text-faint);margin-bottom:4px;">Assignee</div>
        <?php if ($task['assignee_name']): ?>
        <div style="display:flex;align-items:center;gap:8px;">
          <img src="<?= e(avatarUrl($task['assignee_avatar']??null,$task['assignee_name'])) ?>" class="avatar avatar-sm" alt="">
          <span style="font-size:.875rem;"><?= e($task['assignee_name']) ?></span>
        </div>
        <?php else: ?>
        <span style="font-size:.85rem;color:var(--text-faint);">Unassigned</span>
        <?php endif; ?>
      </div>

      <div class="divider"></div>

      <!-- Reporter -->
      <div style="margin-bottom:12px;">
        <div style="font-size:.75rem;color:var(--text-faint);margin-bottom:4px;">Reporter</div>
        <div style="display:flex;align-items:center;gap:8px;">
          <img src="<?= e(avatarUrl($task['creator_avatar']??null,$task['creator_name'])) ?>" class="avatar avatar-sm" alt="">
          <span style="font-size:.875rem;"><?= e($task['creator_name'] ?? '') ?></span>
        </div>
      </div>

      <div class="divider"></div>

      <div style="display:flex;flex-direction:column;gap:8px;">
        <div style="display:flex;justify-content:space-between;font-size:.83rem;">
          <span class="text-faint">Project</span>
          <a href="/projects/<?= $task['project_id'] ?>" style="color:var(--primary-light);"><?= e($task['project_name'] ?? '') ?></a>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:.83rem;">
          <span class="text-faint">Milestone</span>
          <span><?= e($task['milestone_name'] ?? '—') ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:.83rem;">
          <span class="text-faint">Start Date</span>
          <span><?= $task['start_date'] ? formatDate($task['start_date']) : '—' ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:.83rem;">
          <span class="text-faint">Due Date</span>
          <span class="<?= ($task['due_date'] && isOverdue($task['due_date'])) ? 'text-danger' : '' ?>">
            <?= $task['due_date'] ? formatDate($task['due_date']) : '—' ?>
          </span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:.83rem;">
          <span class="text-faint">Est. Hours</span>
          <span><?= $task['estimated_hours'] ? e($task['estimated_hours']).'h' : '—' ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:.83rem;">
          <span class="text-faint">Actual Hours</span>
          <span><?= $task['actual_hours'] ? e($task['actual_hours']).'h' : '—' ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:.83rem;">
          <span class="text-faint">Created</span>
          <span><?= timeAgo($task['created_at']) ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:.83rem;">
          <span class="text-faint">Updated</span>
          <span><?= timeAgo($task['updated_at']) ?></span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Edit Task Modal -->
<div class="modal-overlay" id="edit-task-modal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title"><i class="bi bi-pencil"></i> Edit Task</span>
      <button class="modal-close" onclick="closeModal('edit-task-modal')"><i class="bi bi-x"></i></button>
    </div>
    <div class="modal-body">
      <form method="POST" action="/tasks/<?= $task['id'] ?>/edit" id="edit-task-form">
        <?= csrf_field() ?>

        <div class="form-group">
          <label class="form-label">Title *</label>
          <input type="text" name="title" class="form-control" value="<?= e($task['title']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="4"><?= e($task['description'] ?? '') ?></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
              <?php foreach(['backlog'=>'Backlog','todo'=>'To Do','in_progress'=>'In Progress','in_review'=>'In Review','done'=>'Done'] as $v=>$l): ?>
              <option value="<?= $v ?>" <?= $task['status']===$v?'selected':'' ?>><?= $l ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-control">
              <?php foreach(['low'=>'Low','medium'=>'Medium','high'=>'High','critical'=>'Critical'] as $v=>$l): ?>
              <option value="<?= $v ?>" <?= $task['priority']===$v?'selected':'' ?>><?= $l ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Assigned To</label>
            <select name="assigned_to" class="form-control">
              <option value="">Unassigned</option>
              <?php foreach($members as $m): ?>
              <option value="<?= $m['id'] ?>" <?= $task['assigned_to']==$m['id']?'selected':'' ?>><?= e($m['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Milestone</label>
            <select name="milestone_id" class="form-control">
              <option value="">No Milestone</option>
              <?php foreach($milestones as $ms): ?>
              <option value="<?= $ms['id'] ?>" <?= $task['milestone_id']==$ms['id']?'selected':'' ?>><?= e($ms['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control" value="<?= e($task['due_date'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Estimated Hours</label>
            <input type="number" name="estimated_hours" class="form-control" step="0.5" min="0" value="<?= e($task['estimated_hours'] ?? '') ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Actual Hours</label>
          <input type="number" name="actual_hours" class="form-control" step="0.5" min="0" value="<?= e($task['actual_hours'] ?? '') ?>">
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('edit-task-modal')">Cancel</button>
      <button class="btn btn-primary" onclick="document.getElementById('edit-task-form').submit()">Save Changes</button>
    </div>
  </div>
</div>

<script>
function editComment(id) {
  document.getElementById('comment-text-'+id).style.display='none';
  document.getElementById('comment-edit-'+id).style.display='block';
}
function cancelEdit(id) {
  document.getElementById('comment-text-'+id).style.display='block';
  document.getElementById('comment-edit-'+id).style.display='none';
}
</script>

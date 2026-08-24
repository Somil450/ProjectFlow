<?php $pageTitle = 'Search Results'; ?>

<div class="page-header">
  <div>
    <h1 class="page-title">Search Results</h1>
    <?php if ($query): ?>
    <p class="page-subtitle">Results for "<strong><?= e($query) ?></strong>"</p>
    <?php endif; ?>
  </div>
</div>

<!-- Search form -->
<div class="card mb-20" style="padding:16px;">
  <form method="GET" action="/search" style="display:flex;gap:10px;align-items:center;">
    <input type="text" name="q" class="form-control" placeholder="Search projects, tasks, comments..." value="<?= e($query) ?>" style="flex:1;" autofocus>
    <select name="type" class="form-control" style="max-width:160px;">
      <option value="all" <?= $type==='all'?'selected':'' ?>>All</option>
      <option value="projects" <?= $type==='projects'?'selected':'' ?>>Projects</option>
      <option value="tasks" <?= $type==='tasks'?'selected':'' ?>>Tasks</option>
      <option value="comments" <?= $type==='comments'?'selected':'' ?>>Comments</option>
    </select>
    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
  </form>
</div>

<?php if (!$query): ?>
<div class="empty-state">
  <div class="empty-state-icon"><i class="bi bi-search"></i></div>
  <div class="empty-state-title">Start searching</div>
  <div class="empty-state-text">Search across all your projects, tasks, and comments</div>
</div>
<?php else: ?>

<!-- Projects -->
<?php if (in_array($type,['all','projects']) && !empty($results['projects'])): ?>
<div class="card mb-16">
  <div class="card-header"><span class="card-title"><i class="bi bi-folder2-open"></i> Projects (<?= count($results['projects']) ?>)</span></div>
  <div style="display:flex;flex-direction:column;gap:6px;">
    <?php foreach($results['projects'] as $p): ?>
    <a href="/projects/<?= $p['id'] ?>" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg-card2);border:1px solid var(--border);border-radius:6px;text-decoration:none;transition:all .2s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
      <i class="bi bi-folder2-open" style="color:var(--primary-light);"></i>
      <div style="flex:1;">
        <div style="font-size:.88rem;font-weight:600;color:var(--text);"><?= e($p['name']) ?></div>
        <div style="font-size:.75rem;color:var(--text-faint);"><?= e($p['workspace_name']) ?></div>
      </div>
      <span class="badge badge-<?= statusBadge($p['status']) ?>"><?= e(ucfirst($p['status'])) ?></span>
    </a>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- Tasks -->
<?php if (in_array($type,['all','tasks']) && !empty($results['tasks'])): ?>
<div class="card mb-16">
  <div class="card-header"><span class="card-title"><i class="bi bi-check2-square"></i> Tasks (<?= count($results['tasks']) ?>)</span></div>
  <div style="display:flex;flex-direction:column;gap:6px;">
    <?php foreach($results['tasks'] as $t): ?>
    <a href="/tasks/<?= $t['id'] ?>" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg-card2);border:1px solid var(--border);border-radius:6px;text-decoration:none;transition:all .2s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
      <span class="priority-dot priority-<?= e($t['priority']) ?>"></span>
      <div style="flex:1;">
        <div style="font-size:.88rem;font-weight:600;color:var(--text);"><?= e($t['title']) ?></div>
        <div style="font-size:.75rem;color:var(--text-faint);"><?= e($t['project_name']) ?></div>
      </div>
      <span class="badge badge-<?= statusBadge($t['status']) ?>"><?= e(str_replace('_',' ',ucfirst($t['status']))) ?></span>
    </a>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- Comments -->
<?php if (in_array($type,['all','comments']) && !empty($results['comments'])): ?>
<div class="card mb-16">
  <div class="card-header"><span class="card-title"><i class="bi bi-chat-left"></i> Comments (<?= count($results['comments']) ?>)</span></div>
  <div style="display:flex;flex-direction:column;gap:6px;">
    <?php foreach($results['comments'] as $c): ?>
    <a href="/tasks/<?= $c['task_id'] ?>" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg-card2);border:1px solid var(--border);border-radius:6px;text-decoration:none;transition:all .2s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
      <i class="bi bi-chat-left" style="color:var(--text-faint);"></i>
      <div style="flex:1;">
        <div style="font-size:.85rem;color:var(--text);"><?= e(truncate($c['content'],80)) ?></div>
        <div style="font-size:.75rem;color:var(--text-faint);">By <?= e($c['user_name']) ?> on <?= e($c['task_title']) ?></div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<?php
$total = count($results['projects']) + count($results['tasks']) + count($results['comments']) + count($results['users'] ?? []);
if ($total === 0):
?>
<div class="empty-state">
  <div class="empty-state-icon"><i class="bi bi-search"></i></div>
  <div class="empty-state-title">No results found</div>
  <div class="empty-state-text">Try different keywords or search in a different category</div>
</div>
<?php endif; ?>
<?php endif; ?>

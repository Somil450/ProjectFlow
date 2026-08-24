<?php $pageTitle = 'Dashboard'; ?>

<!-- Page Header -->
<div class="page-header">
  <div>
    <h1 class="page-title">Good <?= date('H') < 12 ? 'morning' : (date('H') < 17 ? 'afternoon' : 'evening') ?>, <?= e(explode(' ', $user['name'])[0]) ?> 👋</h1>
    <p class="page-subtitle"><?= date('l, F j, Y') ?> — Here's your project overview</p>
  </div>
  <a href="/projects/create" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> New Project
  </a>
</div>

<!-- Stats Row -->
<div class="stat-cards mb-20">
  <div class="stat-card" style="--accent-color:var(--primary)">
    <div class="stat-icon"></div>
    <div class="stat-icon-inner"><i class="bi bi-folder2-open"></i></div>
    <div class="stat-value"><?= $totalProjects ?></div>
    <div class="stat-label">Total Projects</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--success)">
    <div class="stat-icon"></div>
    <div class="stat-icon-inner"><i class="bi bi-check2-circle"></i></div>
    <div class="stat-value"><?= $activeProjects ?></div>
    <div class="stat-label">Active Projects</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--warning)">
    <div class="stat-icon"></div>
    <div class="stat-icon-inner"><i class="bi bi-check2-square"></i></div>
    <div class="stat-value"><?= $totalMyTasks ?></div>
    <div class="stat-label">My Tasks</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--danger)">
    <div class="stat-icon"></div>
    <div class="stat-icon-inner"><i class="bi bi-exclamation-triangle"></i></div>
    <div class="stat-value"><?= $overdueCount ?></div>
    <div class="stat-label">Overdue Tasks</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--info)">
    <div class="stat-icon"></div>
    <div class="stat-icon-inner"><i class="bi bi-trophy"></i></div>
    <div class="stat-value"><?= $completedProjects ?></div>
    <div class="stat-label">Completed Projects</div>
  </div>
</div>

<!-- Charts Row -->
<div class="section-grid mb-20">
  <!-- Tasks by Status chart -->
  <div class="chart-card">
    <div class="chart-title">My Tasks by Status</div>
    <canvas id="statusChart" height="220"></canvas>
  </div>

  <!-- Completed over time -->
  <div class="chart-card">
    <div class="chart-title">Tasks Completed (Last 30 days)</div>
    <canvas id="completedChart" height="220"></canvas>
  </div>
</div>

<!-- Projects + Activity -->
<div class="section-grid mb-20">
  <!-- Recent Projects -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-folder2-open me-2"></i>My Projects</span>
      <a href="/projects" class="btn btn-secondary btn-sm">View all</a>
    </div>
    <?php if (empty($myProjects)): ?>
    <div class="empty-state">
      <div class="empty-state-icon"><i class="bi bi-folder-x"></i></div>
      <div class="empty-state-title">No projects yet</div>
      <div class="empty-state-text">Create your first project to get started</div>
      <a href="/projects/create" class="btn btn-primary">Create Project</a>
    </div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:8px;">
      <?php foreach(array_slice($myProjects, 0, 5) as $proj): ?>
      <?php
        $total = (int)($proj['total_tasks'] ?? 0);
        $done  = (int)($proj['done_tasks'] ?? 0);
        $pct   = $total > 0 ? round($done / $total * 100) : 0;
      ?>
      <a href="/projects/<?= $proj['id'] ?>" style="display:block;padding:12px;background:var(--bg-card2);border:1px solid var(--border);border-radius:var(--radius-sm);transition:all .2s;text-decoration:none;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
          <div style="display:flex;align-items:center;gap:8px;">
            <span class="project-key"><?= e($proj['key']) ?></span>
            <span style="font-size:.88rem;font-weight:600;color:var(--text);"><?= e($proj['name']) ?></span>
          </div>
          <span class="badge badge-<?= statusBadge($proj['status']) ?>"><?= e(str_replace('_',' ',ucfirst($proj['status']))) ?></span>
        </div>
        <div class="progress"><div class="progress-bar" style="width:<?= $pct ?>%"></div></div>
        <div style="display:flex;justify-content:space-between;margin-top:4px;font-size:.73rem;color:var(--text-faint);">
          <span><?= $done ?>/<?= $total ?> tasks</span>
          <span><?= $pct ?>%</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Recent Activity -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-activity me-2"></i>Recent Activity</span>
    </div>
    <?php if (empty($recentActivities)): ?>
    <div class="empty-state" style="padding:30px;">
      <div class="empty-state-icon"><i class="bi bi-clock-history"></i></div>
      <div class="empty-state-title">No recent activity</div>
    </div>
    <?php else: ?>
    <div class="activity-list">
      <?php foreach(array_slice($recentActivities,0,8) as $act): ?>
      <div class="activity-item">
        <div class="activity-avatar">
          <img src="<?= e(avatarUrl($act['user_avatar'] ?? null, $act['user_name'])) ?>"
               class="avatar avatar-sm" alt="">
        </div>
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

<!-- My Tasks + Upcoming -->
<div class="section-grid">
  <!-- My Tasks -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-check2-square me-2"></i>My Tasks</span>
      <a href="/tasks" class="btn btn-secondary btn-sm">View all</a>
    </div>
    <?php if (empty($myTasks)): ?>
    <div class="empty-state" style="padding:24px;">
      <div class="empty-state-icon"><i class="bi bi-check-all"></i></div>
      <div class="empty-state-title">You're all caught up!</div>
    </div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:6px;">
      <?php foreach(array_slice($myTasks,0,6) as $task): ?>
      <a href="/tasks/<?= $task['id'] ?>" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg-card2);border:1px solid var(--border);border-radius:var(--radius-sm);text-decoration:none;transition:all .2s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <span class="priority-dot priority-<?= e($task['priority']) ?>"></span>
        <span style="flex:1;font-size:.85rem;color:var(--text);"><?= e(truncate($task['title'],45)) ?></span>
        <span class="badge badge-<?= statusBadge($task['status']) ?> fs-xs"><?= e(str_replace('_',' ',ucfirst($task['status']))) ?></span>
        <?php if ($task['due_date']): ?>
        <span class="due-date <?= isOverdue($task['due_date']) ? 'overdue' : '' ?>">
          <i class="bi bi-calendar3"></i> <?= formatDate($task['due_date'],'M j') ?>
        </span>
        <?php endif; ?>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Upcoming Deadlines -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-calendar-event me-2"></i>Upcoming (7 days)</span>
    </div>
    <?php if (empty($upcomingTasks)): ?>
    <div class="empty-state" style="padding:24px;">
      <div class="empty-state-icon"><i class="bi bi-calendar-check"></i></div>
      <div class="empty-state-title">No upcoming deadlines</div>
    </div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:6px;">
      <?php foreach($upcomingTasks as $task): ?>
      <a href="/tasks/<?= $task['id'] ?>" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg-card2);border:1px solid var(--border);border-radius:var(--radius-sm);text-decoration:none;transition:all .2s;" onmouseover="this.style.borderColor='var(--warning)'" onmouseout="this.style.borderColor='var(--border)'">
        <i class="bi bi-clock text-warning"></i>
        <span style="flex:1;font-size:.85rem;color:var(--text);"><?= e(truncate($task['title'],40)) ?></span>
        <span style="font-size:.78rem;color:var(--warning);font-weight:600;"><?= formatDate($task['due_date'],'M j') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
// ── Status Chart ──────────────────────────────────────────────
const statusData = <?= json_encode($statusCounts) ?>;
const statusMap  = { backlog:'Backlog', todo:'To Do', in_progress:'In Progress', in_review:'In Review', done:'Done' };
const statusColors = ['#94a3b8','#f59e0b','#6366f1','#0ea5e9','#10b981'];
const statusLabels = [];
const statusValues = [];

<?php
$statusMap2 = ['backlog'=>0,'todo'=>0,'in_progress'=>0,'in_review'=>0,'done'=>0];
foreach($statusCounts as $sc) {
    $s = str_replace(' ','_',strtolower($sc['status']));
    $statusMap2[$s] = (int)$sc['cnt'];
}
?>
const sData = <?= json_encode(array_values($statusMap2)) ?>;
const sLabels = ['Backlog','To Do','In Progress','In Review','Done'];

const statusCtx = document.getElementById('statusChart');
if(statusCtx) {
  new Chart(statusCtx, {
    type: 'doughnut',
    data: { labels: sLabels, datasets:[{ data:sData, backgroundColor:['#475569','#f59e0b','#6366f1','#0ea5e9','#10b981'], borderWidth:0, hoverOffset:6 }] },
    options: { responsive:true, plugins:{ legend:{position:'bottom',labels:{color:'#94a3b8',font:{size:11},padding:14}}, tooltip:{callbacks:{label:c=>`${c.label}: ${c.parsed}`}} }, cutout:'65%' }
  });
}

// ── Completed Over Time ───────────────────────────────────────
const completedData = <?= json_encode($completedOverTime) ?>;
const compLabels = completedData.map(r => r.date ? new Date(r.date).toLocaleDateString('en-US',{month:'short',day:'numeric'}) : '');
const compValues = completedData.map(r => parseInt(r.count) || 0);

const completedCtx = document.getElementById('completedChart');
if(completedCtx) {
  new Chart(completedCtx, {
    type: 'line',
    data: { labels:compLabels, datasets:[{
      label:'Completed',
      data:compValues,
      borderColor:'#10b981',
      backgroundColor:'rgba(16,185,129,.1)',
      fill:true,
      tension:.4,
      pointBackgroundColor:'#10b981',
      pointRadius:4,
    }] },
    options: { responsive:true, plugins:{legend:{display:false}}, scales:{
      x:{ticks:{color:'#475569',font:{size:11}},grid:{color:'rgba(255,255,255,.04)'}},
      y:{ticks:{color:'#475569',font:{size:11},stepSize:1},grid:{color:'rgba(255,255,255,.04)'}}
    } }
  });
}
</script>

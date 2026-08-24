<?php $pageTitle = 'Admin Dashboard'; ?>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-shield-check" style="color:var(--primary-light);"></i> Admin Panel</h1>
    <p class="page-subtitle">Platform administration and monitoring</p>
  </div>
</div>

<!-- Tabs -->
<div class="tabs mb-20">
  <a href="/admin" class="tab <?= str_ends_with($_SERVER['REQUEST_URI'],'/admin')?'active':'' ?>"><i class="bi bi-grid"></i> Overview</a>
  <a href="/admin/users" class="tab <?= str_contains($_SERVER['REQUEST_URI'],'/users')?'active':'' ?>"><i class="bi bi-people"></i> Users</a>
  <a href="/admin/workspaces" class="tab <?= str_contains($_SERVER['REQUEST_URI'],'/workspaces')?'active':'' ?>"><i class="bi bi-building"></i> Workspaces</a>
  <a href="/admin/projects" class="tab <?= str_contains($_SERVER['REQUEST_URI'],'/projects')?'active':'' ?>"><i class="bi bi-folder2-open"></i> Projects</a>
  <a href="/admin/settings" class="tab <?= str_contains($_SERVER['REQUEST_URI'],'/settings')?'active':'' ?>"><i class="bi bi-gear"></i> Settings</a>
</div>

<!-- Stats Row -->
<div class="stat-cards mb-20">
  <div class="stat-card" style="--accent-color:var(--primary)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-people"></i></div>
    <div class="stat-value"><?= $stats['total_users'] ?></div><div class="stat-label">Total Users</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--success)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-person-check"></i></div>
    <div class="stat-value"><?= $stats['active_users'] ?></div><div class="stat-label">Active Users</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--info)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-building"></i></div>
    <div class="stat-value"><?= $stats['total_workspaces'] ?></div><div class="stat-label">Workspaces</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--warning)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-folder2-open"></i></div>
    <div class="stat-value"><?= $stats['total_projects'] ?></div><div class="stat-label">Projects</div>
  </div>
  <div class="stat-card" style="--accent-color:var(--secondary)">
    <div class="stat-icon"></div><div class="stat-icon-inner"><i class="bi bi-check2-square"></i></div>
    <div class="stat-value"><?= $stats['total_tasks'] ?></div><div class="stat-label">Tasks</div>
  </div>
</div>

<div class="section-grid">
  <!-- Tasks Chart -->
  <div class="chart-card">
    <div class="chart-title">Tasks Created (Last 7 Days)</div>
    <canvas id="adminChart" height="220"></canvas>
  </div>

  <!-- Recent Users -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-person-plus"></i> Recent Users</span>
      <a href="/admin/users" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <div style="display:flex;flex-direction:column;gap:8px;">
      <?php foreach($recentUsers as $u): ?>
      <div style="display:flex;align-items:center;gap:10px;">
        <img src="<?= e(avatarUrl($u['avatar']??null,$u['name'])) ?>" class="avatar avatar-sm" alt="">
        <div style="flex:1;">
          <div style="font-size:.875rem;font-weight:500;"><?= e($u['name']) ?></div>
          <div style="font-size:.73rem;color:var(--text-faint);"><?= e($u['email']) ?></div>
        </div>
        <span class="badge badge-<?= $u['role']==='super_admin'?'danger':'secondary' ?>"><?= e(str_replace('_',' ',ucfirst($u['role']))) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script>
const labels = <?= json_encode(array_column($tasksByDay,'date')) ?>;
const values = <?= json_encode(array_column($tasksByDay,'count')) ?>;
const ctx = document.getElementById('adminChart');
if (ctx) {
  new Chart(ctx, {
    type:'bar',
    data: { labels, datasets:[{ label:'Tasks', data:values, backgroundColor:'rgba(99,102,241,.7)', borderRadius:6 }] },
    options: { responsive:true, plugins:{legend:{display:false}}, scales:{
      x:{ticks:{color:'#475569'},grid:{display:false}},
      y:{ticks:{color:'#475569',stepSize:1},grid:{color:'rgba(255,255,255,.04)'}}
    } }
  });
}
</script>

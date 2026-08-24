<?php $pageTitle = $project['name'] . ' — Analytics'; ?>

<div class="breadcrumb">
  <a href="/projects">Projects</a>
  <i class="bi bi-chevron-right"></i>
  <a href="/projects/<?= $project['id'] ?>"><?= e($project['name']) ?></a>
  <i class="bi bi-chevron-right"></i>
  <span class="breadcrumb-current">Analytics</span>
</div>

<div class="page-header">
  <h1 class="page-title"><i class="bi bi-bar-chart"></i> Project Analytics</h1>
</div>

<div class="section-grid mb-20">
  <div class="chart-card">
    <div class="chart-title">Task Completion Trend (Last 30 Days)</div>
    <canvas id="trendChart" height="220"></canvas>
  </div>
  
  <div class="chart-card">
    <div class="chart-title">Tasks by Status</div>
    <canvas id="statusChart" height="220"></canvas>
  </div>
</div>

<div class="section-grid">
  <div class="card">
    <div class="card-header"><span class="card-title">Team Workload</span></div>
    <?php if (empty($workload)): ?>
    <div style="padding:20px;text-align:center;color:var(--text-faint);">No data available</div>
    <?php else: ?>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Member</th>
            <th>Total Tasks</th>
            <th>Completed</th>
            <th>Progress</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($workload as $wl): 
            $tot = (int)$wl['task_count'];
            $don = (int)$wl['done_count'];
            $pct = $tot>0 ? round($don/$tot*100) : 0;
          ?>
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:8px;">
                <img src="<?= e(avatarUrl($wl['avatar']??null,$wl['name'])) ?>" class="avatar avatar-sm" alt="">
                <span style="font-weight:500;"><?= e($wl['name']) ?></span>
              </div>
            </td>
            <td><?= $tot ?></td>
            <td class="text-success"><?= $don ?></td>
            <td style="width:120px;">
              <div class="progress"><div class="progress-bar <?= $pct===100?'success':'' ?>" style="width:<?= $pct ?>%"></div></div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
// Trend chart
const trendData = <?= json_encode($completedOverTime) ?>;
const trendCtx = document.getElementById('trendChart');
if (trendCtx && trendData.length > 0) {
  new Chart(trendCtx, {
    type: 'line',
    data: {
      labels: trendData.map(d => new Date(d.date).toLocaleDateString('en-US',{month:'short',day:'numeric'})),
      datasets: [{ label:'Tasks Completed', data:trendData.map(d=>parseInt(d.count)), borderColor:'#10b981', backgroundColor:'rgba(16,185,129,0.1)', fill:true, tension:0.4 }]
    },
    options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,ticks:{stepSize:1}}} }
  });
}

// Status chart
const statusData = <?= json_encode($statusCounts) ?>;
const statusCtx = document.getElementById('statusChart');
if (statusCtx && statusData.length > 0) {
  const map = {backlog:'Backlog',todo:'To Do',in_progress:'In Progress',in_review:'In Review',done:'Done'};
  const colors = {'backlog':'#94a3b8','todo':'#f59e0b','in_progress':'#6366f1','in_review':'#0ea5e9','done':'#10b981'};
  new Chart(statusCtx, {
    type: 'pie',
    data: {
      labels: statusData.map(d => map[d.status]||d.status),
      datasets: [{ data: statusData.map(d=>parseInt(d.cnt)), backgroundColor: statusData.map(d=>colors[d.status]||'#475569'), borderWidth:0 }]
    },
    options: { responsive:true, plugins:{legend:{position:'right'}}}
  });
}
</script>

<?php
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
$authUser   = $user ?? auth();
$unread     = $unreadNotifs ?? 0;

function isActive(string $pattern): string {
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    return (str_starts_with($uri, $pattern) || $uri === $pattern) ? 'active' : '';
}
?>
<aside class="sidebar" id="sidebar">

  <!-- Logo -->
  <div class="sidebar-logo">
    <i class="bi bi-layers-half"></i>
    <span>ProjectFlow</span>
  </div>

  <!-- Main Nav -->
  <div class="sidebar-section">
    <div class="sidebar-label">Main</div>
    <nav class="sidebar-nav">
      <a href="/dashboard" class="<?= isActive('/dashboard') ?>">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
      </a>
      <a href="/workspaces" class="<?= isActive('/workspaces') ?>">
        <i class="bi bi-building"></i> Workspaces
      </a>
      <a href="/projects" class="<?= isActive('/projects') ?>">
        <i class="bi bi-folder2-open"></i> Projects
      </a>
      <a href="/tasks" class="<?= isActive('/tasks') ?>">
        <i class="bi bi-check2-square"></i> My Tasks
      </a>
    </nav>
  </div>

  <!-- Workspace Projects -->
  <?php
  $sidebarProjects = [];
  if ($authUser) {
      try {
          $db = \Core\Database::getInstance();
          $sidebarProjects = $db->fetchAll(
              "SELECT p.id, p.name, p.key, p.status FROM projects p
               JOIN project_members pm ON pm.project_id = p.id AND pm.user_id = ?
               WHERE p.status != 'archived' ORDER BY p.updated_at DESC LIMIT 6",
              [$authUser['id']]
          );
      } catch(\Exception $e) {}
  }
  ?>
  <?php if (!empty($sidebarProjects)): ?>
  <div class="sidebar-section">
    <div class="sidebar-label">Recent Projects</div>
    <nav class="sidebar-nav">
      <?php foreach ($sidebarProjects as $sp): ?>
      <a href="/projects/<?= $sp['id'] ?>/board" class="<?= str_contains($currentUri, "/projects/{$sp['id']}") ? 'active' : '' ?>">
        <i class="bi bi-kanban" style="color:var(--primary-light);"></i>
        <span class="truncate" style="max-width:140px;"><?= e($sp['name']) ?></span>
        <span style="margin-left:auto;font-size:.7rem;color:var(--text-faint);background:var(--bg-card2);padding:1px 5px;border-radius:4px;"><?= e($sp['key']) ?></span>
      </a>
      <?php endforeach; ?>
    </nav>
  </div>
  <?php endif; ?>

  <!-- Other -->
  <div class="sidebar-section">
    <div class="sidebar-label">Tools</div>
    <nav class="sidebar-nav">
      <a href="/notifications" class="<?= isActive('/notifications') ?>">
        <i class="bi bi-bell"></i> Notifications
        <?php if ($unread > 0): ?>
        <span class="badge-count"><?= $unread ?></span>
        <?php endif; ?>
      </a>
      <a href="/search" class="<?= isActive('/search') ?>">
        <i class="bi bi-search"></i> Search
      </a>
      <a href="/profile" class="<?= isActive('/profile') ?>">
        <i class="bi bi-person-circle"></i> Profile
      </a>
      <a href="/settings" class="<?= isActive('/settings') ?>">
        <i class="bi bi-gear"></i> Settings
      </a>
      <?php if (($authUser['role'] ?? '') === 'super_admin'): ?>
      <a href="/admin" class="<?= isActive('/admin') ?>">
        <i class="bi bi-shield-check"></i> Admin Panel
      </a>
      <?php endif; ?>
    </nav>
  </div>

  <!-- User -->
  <div class="sidebar-workspace">
    <?php if ($authUser): ?>
    <div class="workspace-switcher">
      <img src="<?= e(avatarUrl($authUser['avatar'] ?? null, $authUser['name'])) ?>"
           alt="<?= e($authUser['name']) ?>"
           class="avatar avatar-sm">
      <div>
        <div class="ws-name"><?= e($authUser['name']) ?></div>
        <div style="font-size:.7rem;color:var(--text-faint);"><?= e(str_replace('_',' ', ucfirst($authUser['role']))) ?></div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</aside>

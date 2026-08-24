<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?= csrf_token() ?>">
<title><?= e($pageTitle ?? 'ProjectFlow') ?> — ProjectFlow</title>
<meta name="description" content="<?= e($pageDesc ?? 'Modern Project Management Platform') ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="/assets/css/app.css">
<?php if (!empty($extraHead)) echo $extraHead; ?>
</head>
<body>
<div class="app-wrapper">

  <!-- ── Sidebar ─────────────────────────────────────────── -->
  <?php include BASE_PATH . '/app/views/partials/sidebar.php'; ?>

  <!-- ── Main ────────────────────────────────────────────── -->
  <div class="main-content">

    <!-- ── Top Nav ──────────────────────────────────────── -->
    <?php include BASE_PATH . '/app/views/partials/topnav.php'; ?>

    <!-- ── Content ──────────────────────────────────────── -->
    <div class="page-content">
      <?php
      // Flash message
      $flashMsg = $flash ?? null;
      if ($flashMsg): ?>
      <div class="toast-container" style="position:static;margin-bottom:16px;max-width:100%;">
        <div class="toast toast-<?= e($flashMsg['type']) ?>" id="flash-message">
          <i class="bi <?= $flashMsg['type']==='success' ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?> toast-icon"></i>
          <div class="toast-content">
            <div class="toast-title"><?= e($flashMsg['message']) ?></div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <?= $content ?>
    </div>
  </div>
</div>

<!-- ── Toast Container ───────────────────────────────────── -->
<div class="toast-container" id="toast-container"></div>

<!-- ── Scripts ───────────────────────────────────────────── -->
<script>
window.__flash__ = <?= json_encode($flash ?? null) ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script src="/assets/js/app.js"></script>
<?php if (!empty($extraScripts)) echo $extraScripts; ?>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?= csrf_token() ?>">
<title><?= e($pageTitle ?? 'Sign In') ?> — ProjectFlow</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="auth-body">

<div class="auth-bg-orb auth-bg-orb-1"></div>
<div class="auth-bg-orb auth-bg-orb-2"></div>

<?= $content ?>

<div class="toast-container" id="toast-container"></div>
<script src="/assets/js/app.js"></script>
</body>
</html>

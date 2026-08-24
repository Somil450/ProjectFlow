<div class="auth-card">
  <div class="auth-logo">
    <div class="auth-logo-text"><i class="bi bi-layers-half"></i> ProjectFlow</div>
  </div>
  <h1 class="auth-title">Reset password</h1>
  <p class="auth-subtitle">Enter your new password below</p>

  <?php if (!empty($error)): ?><div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($error) ?></div><?php endif; ?>

  <form method="POST" action="/reset-password/<?= e($token) ?>">
    <?= csrf_field() ?>
    <div class="form-group">
      <label class="form-label">New password</label>
      <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required autofocus>
    </div>
    <div class="form-group">
      <label class="form-label">Confirm new password</label>
      <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat new password" required>
    </div>
    <button type="submit" class="btn btn-primary btn-block">
      <i class="bi bi-shield-check"></i> Reset Password
    </button>
  </form>
</div>

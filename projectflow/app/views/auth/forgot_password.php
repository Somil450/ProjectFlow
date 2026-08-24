<div class="auth-card">
  <div class="auth-logo">
    <div class="auth-logo-text"><i class="bi bi-layers-half"></i> ProjectFlow</div>
  </div>

  <h1 class="auth-title">Forgot your password?</h1>
  <p class="auth-subtitle">Enter your email and we'll send you a reset link</p>

  <?php if (!empty($error)):   ?><div class="alert alert-error">  <i class="bi bi-exclamation-circle"></i> <?= e($error) ?></div><?php endif; ?>
  <?php if (!empty($success)): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= e($success) ?></div><?php endif; ?>

  <?php if (empty($success)): ?>
  <form method="POST" action="/forgot-password">
    <?= csrf_field() ?>
    <div class="form-group">
      <label class="form-label" for="email">Email address</label>
      <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required autofocus>
    </div>
    <button type="submit" class="btn btn-primary btn-block">
      <i class="bi bi-send"></i> Send Reset Link
    </button>
  </form>
  <?php endif; ?>

  <div style="text-align:center;margin-top:20px;font-size:.875rem;">
    <a href="/login" style="color:var(--primary-light);">← Back to sign in</a>
  </div>
</div>

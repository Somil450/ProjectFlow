<div class="auth-card">
  <div class="auth-logo">
    <div class="auth-logo-text"><i class="bi bi-layers-half"></i> ProjectFlow</div>
    <div style="font-size:.8rem;color:var(--text-faint);margin-top:4px;">Modern project management for teams</div>
  </div>

  <h1 class="auth-title">Welcome back</h1>
  <p class="auth-subtitle">Sign in to your account to continue</p>

  <?php if (!empty($error)): ?>
  <div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> <?= e($error) ?></div>
  <?php endif; ?>
  <?php if (!empty($success)): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= e($success) ?></div>
  <?php endif; ?>
  <?php if (isset($_GET['error']) && $_GET['error'] === 'deactivated'): ?>
  <div class="alert alert-error"><i class="bi bi-exclamation-circle"></i> Your account has been deactivated. Please contact support.</div>
  <?php endif; ?>

  <form method="POST" action="/login" novalidate>
    <?= csrf_field() ?>

    <div class="form-group">
      <label class="form-label" for="email">Email address</label>
      <input type="email" id="email" name="email" class="form-control"
             placeholder="you@example.com"
             value="<?= e($email ?? '') ?>" required autofocus autocomplete="email">
    </div>

    <div class="form-group">
      <label class="form-label" for="password">
        Password
        <a href="/forgot-password" style="float:right;font-weight:400;color:var(--primary-light);font-size:.8rem;">Forgot password?</a>
      </label>
      <div style="position:relative;">
        <input type="password" id="password" name="password" class="form-control"
               placeholder="Enter your password" required autocomplete="current-password">
        <button type="button" onclick="togglePass(this)"
                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-faint);cursor:pointer;">
          <i class="bi bi-eye"></i>
        </button>
      </div>
    </div>

    <div class="form-group" style="display:flex;align-items:center;gap:8px;">
      <input type="checkbox" id="remember" name="remember" value="1"
             style="width:16px;height:16px;accent-color:var(--primary);cursor:pointer;">
      <label for="remember" style="font-size:.875rem;color:var(--text-muted);cursor:pointer;margin:0;">Remember me for 30 days</label>
    </div>

    <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:4px;">
      <i class="bi bi-box-arrow-in-right"></i> Sign In
    </button>
  </form>

  <div style="text-align:center;margin-top:20px;font-size:.875rem;color:var(--text-muted);">
    Don't have an account?
    <a href="/register" style="color:var(--primary-light);font-weight:600;">Create one</a>
  </div>

  <!-- Demo accounts -->
  <div style="margin-top:20px;padding:14px;background:var(--bg-card2);border:1px solid var(--border);border-radius:var(--radius-sm);">
    <div style="font-size:.75rem;font-weight:700;color:var(--text-faint);text-transform:uppercase;letter-spacing:.05em;margin-bottom:8px;">Demo Accounts (Password: Demo@1234)</div>
    <div style="display:flex;flex-direction:column;gap:4px;">
      <button type="button" class="demo-fill" data-email="admin@example.com" style="text-align:left;background:none;border:none;color:var(--primary-light);font-size:.8rem;cursor:pointer;padding:2px 0;">
        <i class="bi bi-shield-check"></i> admin@example.com — Super Admin
      </button>
      <button type="button" class="demo-fill" data-email="owner@example.com" style="text-align:left;background:none;border:none;color:var(--text-muted);font-size:.8rem;cursor:pointer;padding:2px 0;">
        <i class="bi bi-building"></i> owner@example.com — Workspace Owner
      </button>
      <button type="button" class="demo-fill" data-email="manager@example.com" style="text-align:left;background:none;border:none;color:var(--text-muted);font-size:.8rem;cursor:pointer;padding:2px 0;">
        <i class="bi bi-person-badge"></i> manager@example.com — Project Manager
      </button>
      <button type="button" class="demo-fill" data-email="member@example.com" style="text-align:left;background:none;border:none;color:var(--text-muted);font-size:.8rem;cursor:pointer;padding:2px 0;">
        <i class="bi bi-person"></i> member@example.com — Team Member
      </button>
    </div>
  </div>
</div>

<script>
function togglePass(btn) {
  const input = btn.previousElementSibling;
  const isPass = input.type === 'password';
  input.type = isPass ? 'text' : 'password';
  btn.querySelector('i').className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
}

document.querySelectorAll('.demo-fill').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('email').value = btn.dataset.email;
    document.getElementById('password').value = 'Demo@1234';
  });
});
</script>

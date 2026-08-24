<div class="auth-card">
  <div class="auth-logo">
    <div class="auth-logo-text"><i class="bi bi-layers-half"></i> ProjectFlow</div>
  </div>

  <h1 class="auth-title">Create your account</h1>
  <p class="auth-subtitle">Start managing projects with your team</p>

  <?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <div>
      <?php foreach($errors as $err): ?>
      <div><i class="bi bi-dot"></i> <?= e($err) ?></div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <form method="POST" action="/register" novalidate>
    <?= csrf_field() ?>

    <div class="form-group">
      <label class="form-label" for="name">Full name</label>
      <input type="text" id="name" name="name" class="form-control"
             placeholder="John Doe"
             value="<?= old('name') ?>" required autofocus>
    </div>

    <div class="form-group">
      <label class="form-label" for="email">Email address</label>
      <input type="email" id="email" name="email" class="form-control"
             placeholder="you@example.com"
             value="<?= old('email') ?>" required autocomplete="email">
    </div>

    <div class="form-group">
      <label class="form-label" for="password">Password</label>
      <div style="position:relative;">
        <input type="password" id="password" name="password" class="form-control"
               placeholder="Min. 8 characters" required>
        <button type="button" onclick="togglePass(this)"
                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-faint);cursor:pointer;">
          <i class="bi bi-eye"></i>
        </button>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label" for="password_confirmation">Confirm password</label>
      <input type="password" id="password_confirmation" name="password_confirmation"
             class="form-control" placeholder="Repeat your password" required>
    </div>

    <button type="submit" class="btn btn-primary btn-block btn-lg">
      <i class="bi bi-person-plus"></i> Create Account
    </button>
  </form>

  <div style="text-align:center;margin-top:20px;font-size:.875rem;color:var(--text-muted);">
    Already have an account?
    <a href="/login" style="color:var(--primary-light);font-weight:600;">Sign in</a>
  </div>
</div>

<script>
function togglePass(btn) {
  const input = btn.previousElementSibling;
  input.type = input.type === 'password' ? 'text' : 'password';
  btn.querySelector('i').className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>

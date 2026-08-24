<?php $pageTitle = 'Edit Profile'; ?>

<div class="page-header">
  <h1 class="page-title">Edit Profile</h1>
  <a href="/profile" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

  <!-- Profile Info -->
  <div class="card">
    <div style="font-size:.9rem;font-weight:700;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--border);">
      <i class="bi bi-person-circle"></i> Personal Information
    </div>

    <!-- Avatar upload -->
    <div style="text-align:center;margin-bottom:20px;">
      <img src="<?= e(avatarUrl($profile['avatar']??null,$profile['name'])) ?>" class="avatar avatar-xl" alt="">
      <div style="margin-top:12px;">
        <form method="POST" action="/profile/avatar" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <label class="btn btn-secondary btn-sm" for="avatar-upload" style="cursor:pointer;">
            <i class="bi bi-camera"></i> Change Photo
          </label>
          <input type="file" id="avatar-upload" name="avatar" accept="image/*" style="display:none;"
                 onchange="this.form.submit()">
        </form>
      </div>
    </div>

    <form method="POST" action="/profile/edit">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Full Name *</label>
        <input type="text" name="name" class="form-control" value="<?= e($profile['name']) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Job Title</label>
        <input type="text" name="job_title" class="form-control" value="<?= e($profile['job_title'] ?? '') ?>" placeholder="e.g. Senior Developer">
      </div>
      <div class="form-group">
        <label class="form-label">Bio</label>
        <textarea name="bio" class="form-control" rows="3" placeholder="Tell us about yourself..."><?= e($profile['bio'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Timezone</label>
        <select name="timezone" class="form-control">
          <?php
          $tz = ['UTC','America/New_York','America/Los_Angeles','America/Chicago','Europe/London','Europe/Paris','Europe/Berlin','Asia/Tokyo','Asia/Kolkata','Australia/Sydney'];
          foreach($tz as $t): ?>
          <option value="<?= $t ?>" <?= ($profile['timezone']??'UTC')===$t?'selected':'' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary btn-block"><i class="bi bi-check2"></i> Save Changes</button>
    </form>
  </div>

  <!-- Change Password -->
  <div class="card" style="align-self:start;">
    <div style="font-size:.9rem;font-weight:700;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--border);">
      <i class="bi bi-shield-lock"></i> Change Password
    </div>
    <form method="POST" action="/profile/password">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Current Password</label>
        <input type="password" name="current_password" class="form-control" required autocomplete="current-password">
      </div>
      <div class="form-group">
        <label class="form-label">New Password</label>
        <input type="password" name="new_password" class="form-control" required autocomplete="new-password" minlength="8">
      </div>
      <div class="form-group">
        <label class="form-label">Confirm New Password</label>
        <input type="password" name="new_password_confirmation" class="form-control" required autocomplete="new-password">
      </div>
      <button type="submit" class="btn btn-primary btn-block"><i class="bi bi-shield-check"></i> Update Password</button>
    </form>

    <div class="divider"></div>

    <!-- Account info -->
    <div style="font-size:.85rem;">
      <div style="display:flex;justify-content:space-between;margin-bottom:8px;padding:8px 0;border-bottom:1px solid var(--border);">
        <span class="text-muted">Email</span>
        <span><?= e($profile['email']) ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;margin-bottom:8px;padding:8px 0;border-bottom:1px solid var(--border);">
        <span class="text-muted">Role</span>
        <span class="badge badge-primary"><?= e(str_replace('_',' ',ucfirst($profile['role']))) ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;padding:8px 0;">
        <span class="text-muted">Member since</span>
        <span><?= formatDate($profile['created_at'],'M d, Y') ?></span>
      </div>
    </div>
  </div>
</div>

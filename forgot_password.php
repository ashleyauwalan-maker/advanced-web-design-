<?php
require 'connection.php';
require 'layout.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $stmt = $conn->prepare('SELECT id FROM users WHERE email=?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    // Always show success (security: don't reveal whether email exists)
    $message = 'If that email is registered, a password reset link has been sent. Check your inbox.';
    $stmt->close();
}

layout_head('Reset Password', true);
?>

<div class="auth-wrap">
  <div class="auth-panel auth-brand">
    <div class="auth-brand-inner">
      <div class="logo-mark">UniPortal</div>
      <div class="tagline">Student Information System</div>
      <p class="brand-quote">"Locked out? We'll get you back in."</p>
    </div>
  </div>

  <div class="auth-panel">
    <div class="auth-form-wrap">
      <h1>Reset password</h1>
      <p class="sub">Enter your email and we'll send a reset link.</p>

      <?php if ($message): ?>
        <div class="alert alert-success"><?= $message ?></div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <div class="form-group">
          <label class="form-label">Email address</label>
          <input class="form-control" type="email" name="email" placeholder="you@university.ac" required autofocus>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Send reset link</button>
      </form>

      <hr class="divider">
      <p style="font-size:.88rem;text-align:center;color:var(--ink-soft);">
        <a href="login.php">← Back to sign in</a>
      </p>

      <div class="alert alert-info" style="margin-top:1rem;">
        <strong>Note:</strong> Email delivery requires SMTP configuration on your server. This is a demo implementation.
      </div>
    </div>
  </div>
</div>

<?php layout_foot(); ?>

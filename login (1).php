<?php
session_start();
require 'connection.php';
require 'layout.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = $conn->prepare('SELECT id, fullname, password, role FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->bind_result($id, $fullname, $hashed, $role);
        $stmt->fetch();
        $stmt->close();

        if ($id && password_verify($password, $hashed)) {
            // Regenerate session ID to prevent fixation
            session_regenerate_id(true);
            $_SESSION['user_id']   = $id;
            $_SESSION['user_name'] = $fullname;
            $_SESSION['user_role'] = $role;
            $_SESSION['login_time'] = time();
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}

layout_head('Sign In', true);
?>

<div class="auth-wrap">
  <!-- Brand panel -->
  <div class="auth-panel auth-brand">
    <div class="auth-brand-inner">
      <div class="logo-mark">UniPortal</div>
      <div class="tagline">Student Information System</div>
      <p class="brand-quote">"Knowledge is power. Information is liberating."</p>
      <p class="quote-attr">— Kofi Annan</p>
    </div>
  </div>

  <!-- Form panel -->
  <div class="auth-panel">
    <div class="auth-form-wrap">
      <h1>Welcome back</h1>
      <p class="sub">Sign in to access your student portal.</p>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success">Account created! You can now sign in.</div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <div class="form-group">
          <label class="form-label">Email address</label>
          <input class="form-control" type="email" name="email"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
            placeholder="you@university.ac" required autofocus>
        </div>

        <div class="form-group">
          <label class="form-label" style="display:flex;justify-content:space-between;">
            <span>Password</span>
            <a href="forgot_password.php" style="font-weight:400;font-size:.85rem;">Forgot password?</a>
          </label>
          <input class="form-control" type="password" name="password" placeholder="Your password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Sign in</button>
      </form>

      <hr class="divider">
      <p style="font-size:.88rem;text-align:center;color:var(--ink-soft);">
        New student? <a href="register.php">Create an account</a>
      </p>

      <!-- Demo credentials hint -->
      <div style="margin-top:1.5rem;padding:1rem;background:var(--accent-lt);border-radius:8px;font-size:.82rem;">
        <strong style="color:var(--accent-dk);">Demo credentials</strong><br>
        <span style="color:var(--ink-soft);">Admin — </span>
        <code>admin@portal.ac</code> / <code>password</code>
      </div>
    </div>
  </div>
</div>

<?php layout_foot(); ?>

<?php
session_start();
require 'connection.php';
require 'layout.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$errors = [];
$success = '';
$form = ['fullname' => '', 'email' => '', 'course' => '', 'year' => '1', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitise inputs
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $course   = trim($_POST['course'] ?? '');
    $year     = (int)($_POST['year'] ?? 1);
    $phone    = trim($_POST['phone'] ?? '');

    $form = compact('fullname', 'email', 'course', 'year', 'phone');

    // Validate
    if (empty($fullname)) $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Z]/', $password)) $errors[] = 'Password must contain at least one uppercase letter.';
    if (!preg_match('/[0-9]/', $password)) $errors[] = 'Password must contain at least one number.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (empty($course)) $errors[] = 'Please select your course.';

    // Check email uniqueness
    if (empty($errors)) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'An account with this email already exists.';
        }
        $stmt->close();
    }

    // Create account
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $role   = 'student';

        $stmt = $conn->prepare(
            'INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param('ssss', $fullname, $email, $hashed, $role);
        $stmt->execute();
        $user_id = $conn->insert_id;
        $stmt->close();

        // Generate student ID
        $student_id = 'STU' . str_pad($user_id, 5, '0', STR_PAD_LEFT);
        $stmt = $conn->prepare(
            'INSERT INTO students (user_id, student_id, course, year_of_study, phone) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('issss', $user_id, $student_id, $course, $year, $phone);
        $stmt->execute();
        $stmt->close();

        $success = 'Account created successfully! Your student ID is <strong>' . $student_id . '</strong>. You can now log in.';
        $form = ['fullname' => '', 'email' => '', 'course' => '', 'year' => '1', 'phone' => ''];
    }
}

$courses = [
    'Bachelor of IT',
    'Bachelor of Computer Science',
    'Bachelor of Information Systems',
    'Bachelor of Software Engineering',
    'Diploma in IT',
    'Diploma in Web Development',
];

layout_head('Register', true);
?>

<div class="auth-wrap">
  <!-- Brand panel -->
  <div class="auth-panel auth-brand">
    <div class="auth-brand-inner">
      <div class="logo-mark">UniPortal</div>
      <div class="tagline">Student Information System</div>
      <p class="brand-quote">"Education is the passport to the future."</p>
      <p class="quote-attr">— Malcolm X</p>
    </div>
  </div>

  <!-- Form panel -->
  <div class="auth-panel" style="overflow-y:auto;">
    <div class="auth-form-wrap" style="max-width:480px;">
      <h1>Create account</h1>
      <p class="sub">Join the student portal — it takes under a minute.</p>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?> <a href="login.php">Log in →</a></div>
      <?php endif; ?>

      <?php if ($errors): ?>
        <div class="alert alert-error">
          <?php foreach ($errors as $e): ?><div>• <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Full name</label>
            <input class="form-control" type="text" name="fullname"
              value="<?= htmlspecialchars($form['fullname']) ?>" placeholder="Jane Doe" required>
          </div>
          <div class="form-group">
            <label class="form-label">Phone number</label>
            <input class="form-control" type="tel" name="phone"
              value="<?= htmlspecialchars($form['phone']) ?>" placeholder="+254 7xx xxx xxx">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Email address</label>
          <input class="form-control" type="email" name="email"
            value="<?= htmlspecialchars($form['email']) ?>" placeholder="jane@university.ac" required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Course</label>
            <select class="form-control" name="course" required>
              <option value="">Select course…</option>
              <?php foreach ($courses as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>" <?= $form['course'] === $c ? 'selected' : '' ?>>
                  <?= htmlspecialchars($c) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Year of study</label>
            <select class="form-control" name="year">
              <?php for ($y = 1; $y <= 4; $y++): ?>
                <option value="<?= $y ?>" <?= $form['year'] == $y ? 'selected' : '' ?>>Year <?= $y ?></option>
              <?php endfor; ?>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" id="pw" placeholder="Min 8 chars, 1 uppercase, 1 number" required>
            <div class="pw-meter"><div class="pw-meter-bar" id="pw-bar"></div></div>
            <div class="form-hint" id="pw-hint"></div>
          </div>
          <div class="form-group">
            <label class="form-label">Confirm password</label>
            <input class="form-control" type="password" name="confirm_password" placeholder="Repeat password" required>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Create account</button>
      </form>

      <hr class="divider">
      <p style="font-size:.88rem;text-align:center;color:var(--ink-soft);">
        Already have an account? <a href="login.php">Sign in</a>
      </p>
    </div>
  </div>
</div>

<script>
// Password strength meter
const pw = document.getElementById('pw');
const bar = document.getElementById('pw-bar');
const hint = document.getElementById('pw-hint');
pw.addEventListener('input', () => {
  const v = pw.value;
  let score = 0;
  if (v.length >= 8) score++;
  if (/[A-Z]/.test(v)) score++;
  if (/[0-9]/.test(v)) score++;
  if (/[^A-Za-z0-9]/.test(v)) score++;
  const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
  const colors = ['', '#d93025', '#e67e22', '#2d9cdb', '#1a7f5a'];
  bar.style.width = (score * 25) + '%';
  bar.style.background = colors[score] || 'var(--border)';
  hint.textContent = labels[score] || '';
  hint.style.color = colors[score] || '';
});
</script>

<?php layout_foot(); ?>

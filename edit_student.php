<?php
require 'auth_guard.php';
require 'connection.php';
require 'layout.php';

// Students can only edit their own profile
$target_id = (int)($_GET['id'] ?? 0);
if ($current_user['role'] === 'student' && $target_id !== $current_user['id']) {
    header('Location: dashboard.php'); exit();
}
if (!$target_id) { header('Location: students.php'); exit(); }

// Load user
$stmt = $conn->prepare('SELECT u.id, u.fullname, u.email, u.role, s.course, s.year_of_study, s.phone, s.student_id FROM users u LEFT JOIN students s ON s.user_id=u.id WHERE u.id=?');
$stmt->bind_param('i', $target_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) { echo 'User not found.'; exit(); }

$errors  = [];
$success = '';
$form    = $user;

$courses = [
    'Bachelor of IT','Bachelor of Computer Science',
    'Bachelor of Information Systems','Bachelor of Software Engineering',
    'Diploma in IT','Diploma in Web Development',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $course   = trim($_POST['course'] ?? '');
    $year     = (int)($_POST['year'] ?? 1);
    $phone    = trim($_POST['phone'] ?? '');
    $new_pw   = $_POST['new_password'] ?? '';

    if (empty($fullname)) $errors[] = 'Full name is required.';
    if (!empty($new_pw) && strlen($new_pw) < 8) $errors[] = 'New password must be at least 8 characters.';
    if (!empty($new_pw) && !preg_match('/[A-Z]/', $new_pw)) $errors[] = 'New password must contain an uppercase letter.';

    $form = array_merge($form, compact('fullname', 'course', 'year', 'phone'));

    if (empty($errors)) {
        $stmt = $conn->prepare('UPDATE users SET fullname=? WHERE id=?');
        $stmt->bind_param('si', $fullname, $target_id);
        $stmt->execute();
        $stmt->close();

        if ($user['role'] === 'student') {
            $stmt = $conn->prepare('UPDATE students SET course=?, year_of_study=?, phone=? WHERE user_id=?');
            $stmt->bind_param('sisi', $course, $year, $phone, $target_id);
            $stmt->execute();
            $stmt->close();
        }

        if (!empty($new_pw)) {
            $hashed = password_hash($new_pw, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('UPDATE users SET password=? WHERE id=?');
            $stmt->bind_param('si', $hashed, $target_id);
            $stmt->execute();
            $stmt->close();
        }

        // Update session name if editing self
        if ($target_id === $current_user['id']) {
            $_SESSION['user_name'] = $fullname;
        }

        $success = 'Profile updated successfully.';
    }
}

layout_head('Edit Student');
?>

<div class="app-shell">
  <?php include 'sidebar.php'; ?>
  <main class="main-content">
    <div class="page-header">
      <p class="breadcrumb">Home <span>›</span> <a href="students.php">Students</a> <span>›</span> Edit</p>
      <h1>Edit profile</h1>
      <p><?= htmlspecialchars($user['fullname']) ?></p>
    </div>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
      <div class="alert alert-error"><?php foreach ($errors as $e) echo '<div>• ' . htmlspecialchars($e) . '</div>'; ?></div>
    <?php endif; ?>

    <div class="card" style="max-width:640px;">
      <form method="POST" novalidate>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Full name</label>
            <input class="form-control" type="text" name="fullname" value="<?= htmlspecialchars($form['fullname']) ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Student ID</label>
            <input class="form-control" type="text" value="<?= htmlspecialchars($user['student_id'] ?? '—') ?>" disabled>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Email</label>
          <input class="form-control" type="text" value="<?= htmlspecialchars($user['email']) ?>" disabled>
          <div class="form-hint">Email cannot be changed here.</div>
        </div>

        <?php if ($user['role'] === 'student'): ?>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Course</label>
            <select class="form-control" name="course">
              <option value="">Select…</option>
              <?php foreach ($courses as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>" <?= $form['course'] === $c ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Year of study</label>
            <select class="form-control" name="year">
              <?php for ($y = 1; $y <= 4; $y++): ?>
                <option value="<?= $y ?>" <?= $form['year_of_study'] == $y ? 'selected' : '' ?>>Year <?= $y ?></option>
              <?php endfor; ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Phone</label>
          <input class="form-control" type="tel" name="phone" value="<?= htmlspecialchars($form['phone'] ?? '') ?>">
        </div>
        <?php endif; ?>

        <hr class="divider">
        <p style="font-size:.85rem;color:var(--ink-soft);margin-bottom:1rem;">Leave blank to keep current password</p>
        <div class="form-group">
          <label class="form-label">New password</label>
          <input class="form-control" type="password" name="new_password" placeholder="Min 8 chars, 1 uppercase">
        </div>

        <div style="display:flex;gap:.75rem;margin-top:.5rem;">
          <button type="submit" class="btn btn-primary">Save changes</button>
          <a href="<?= $current_user['role'] === 'student' ? 'dashboard.php' : 'students.php' ?>" class="btn btn-ghost">Cancel</a>
        </div>
      </form>
    </div>
  </main>
</div>

<?php layout_foot(); ?>

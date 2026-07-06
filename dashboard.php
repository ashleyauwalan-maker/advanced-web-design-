<?php
require 'auth_guard.php';
require 'connection.php';
require 'layout.php';

// Fetch stats
$total_students = $conn->query('SELECT COUNT(*) FROM users WHERE role="student"')->fetch_row()[0];
$total_users    = $conn->query('SELECT COUNT(*) FROM users')->fetch_row()[0];

// Fetch current user's student profile (if student)
$student_profile = null;
if ($current_user['role'] === 'student') {
    $stmt = $conn->prepare('SELECT s.*, u.email FROM students s JOIN users u ON u.id=s.user_id WHERE s.user_id=?');
    $stmt->bind_param('i', $current_user['id']);
    $stmt->execute();
    $student_profile = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Recent students (for admin/lecturer)
$recent = [];
if ($current_user['role'] !== 'student') {
    $res = $conn->query('SELECT u.fullname, u.email, u.role, u.created_at, s.student_id, s.course FROM users u LEFT JOIN students s ON s.user_id=u.id ORDER BY u.created_at DESC LIMIT 5');
    while ($r = $res->fetch_assoc()) $recent[] = $r;
}

layout_head('Dashboard');
?>

<div class="app-shell">
  <?php include 'sidebar.php'; ?>

  <main class="main-content">
    <div class="page-header">
      <p class="breadcrumb">Home <span>›</span> Dashboard</p>
      <h1>Good <?= date('H') < 12 ? 'morning' : (date('H') < 17 ? 'afternoon' : 'evening') ?>, <?= htmlspecialchars(explode(' ', $current_user['name'])[0]) ?> 👋</h1>
      <p><?= date('l, j F Y') ?></p>
    </div>

    <?php if ($current_user['role'] !== 'student'): ?>
    <!-- Admin / Lecturer stats -->
    <div class="stat-grid">
      <div class="stat-card accent">
        <div class="stat-label">Total Students</div>
        <div class="stat-value"><?= $total_students ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Total Users</div>
        <div class="stat-value"><?= $total_users ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Your Role</div>
        <div class="stat-value" style="font-size:1.3rem;margin-top:.3rem;"><?= role_badge($current_user['role']) ?></div>
      </div>
    </div>

    <!-- Recent registrations -->
    <div class="card">
      <div class="card-title">Recent registrations</div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Name</th><th>Email</th><th>Student ID</th><th>Course</th><th>Role</th><th>Joined</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($recent)): ?>
              <tr><td colspan="6" style="color:var(--ink-soft);text-align:center;padding:2rem;">No users yet.</td></tr>
            <?php else: ?>
              <?php foreach ($recent as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r['fullname']) ?></td>
                <td style="color:var(--ink-soft);font-size:.85rem;"><?= htmlspecialchars($r['email']) ?></td>
                <td><code><?= htmlspecialchars($r['student_id'] ?? '—') ?></code></td>
                <td><?= htmlspecialchars($r['course'] ?? '—') ?></td>
                <td><?= role_badge($r['role']) ?></td>
                <td style="color:var(--ink-soft);font-size:.82rem;"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div style="margin-top:1rem;">
        <a href="students.php" class="btn btn-ghost btn-sm">View all students →</a>
      </div>
    </div>

    <?php else: ?>
    <!-- Student view -->
    <div class="stat-grid">
      <div class="stat-card accent">
        <div class="stat-label">Student ID</div>
        <div class="stat-value" style="font-size:1.4rem;"><?= htmlspecialchars($student_profile['student_id'] ?? '—') ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Course</div>
        <div class="stat-value" style="font-size:1rem;margin-top:.3rem;"><?= htmlspecialchars($student_profile['course'] ?? '—') ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Year of Study</div>
        <div class="stat-value">Year <?= htmlspecialchars($student_profile['year_of_study'] ?? '—') ?></div>
      </div>
    </div>

    <div class="card">
      <div class="card-title">My profile</div>
      <table>
        <tr><th style="width:180px;">Full Name</th><td><?= htmlspecialchars($current_user['name']) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($student_profile['email'] ?? '—') ?></td></tr>
        <tr><th>Student ID</th><td><code><?= htmlspecialchars($student_profile['student_id'] ?? '—') ?></code></td></tr>
        <tr><th>Course</th><td><?= htmlspecialchars($student_profile['course'] ?? '—') ?></td></tr>
        <tr><th>Year</th><td>Year <?= htmlspecialchars($student_profile['year_of_study'] ?? '—') ?></td></tr>
        <tr><th>Phone</th><td><?= htmlspecialchars($student_profile['phone'] ?? '—') ?></td></tr>
      </table>
      <div style="margin-top:1rem;">
        <a href="profile.php" class="btn btn-ghost btn-sm">Edit profile</a>
      </div>
    </div>
    <?php endif; ?>
  </main>
</div>

<?php layout_foot(); ?>

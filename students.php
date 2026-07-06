<?php
require 'auth_guard.php';
require 'connection.php';
require 'layout.php';

// Only admin/lecturer can manage students
if ($current_user['role'] === 'student') {
    header('Location: dashboard.php');
    exit();
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $del_id = (int)$_POST['delete_id'];
    $stmt = $conn->prepare('DELETE FROM users WHERE id = ? AND role = "student"');
    $stmt->bind_param('i', $del_id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash'] = 'Student record deleted.';
    header('Location: students.php');
    exit();
}

// Search / filter
$search = trim($_GET['q'] ?? '');
$course_filter = trim($_GET['course'] ?? '');

$where = ['u.role = "student"'];
$params = [];
$types  = '';

if ($search !== '') {
    $like = "%$search%";
    $where[] = '(u.fullname LIKE ? OR u.email LIKE ? OR s.student_id LIKE ?)';
    $params = array_merge($params, [$like, $like, $like]);
    $types .= 'sss';
}
if ($course_filter !== '') {
    $where[] = 's.course = ?';
    $params[] = $course_filter;
    $types .= 's';
}

$sql = 'SELECT u.id, u.fullname, u.email, u.created_at, s.student_id, s.course, s.year_of_study, s.phone
        FROM users u LEFT JOIN students s ON s.user_id = u.id
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY u.created_at DESC';

if ($params) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}
$students = $result->fetch_all(MYSQLI_ASSOC);

// Get distinct courses for filter
$courses_res = $conn->query('SELECT DISTINCT course FROM students WHERE course IS NOT NULL ORDER BY course');
$courses = $courses_res->fetch_all(MYSQLI_ASSOC);

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

layout_head('Students');
?>

<div class="app-shell">
  <?php include 'sidebar.php'; ?>

  <main class="main-content">
    <div class="page-header">
      <p class="breadcrumb">Home <span>›</span> Students</p>
      <h1>Students</h1>
      <p><?= count($students) ?> record<?= count($students) !== 1 ? 's' : '' ?><?= $search ? ' matching "' . htmlspecialchars($search) . '"' : '' ?></p>
    </div>

    <?php if ($flash): ?>
      <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <!-- Filter bar -->
    <div class="card" style="margin-bottom:1.5rem;padding:1rem 1.25rem;">
      <form method="GET" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:flex-end;">
        <div style="flex:1;min-width:200px;">
          <label class="form-label" style="margin-bottom:.3rem;">Search</label>
          <input class="form-control" type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Name, email, or student ID…">
        </div>
        <div style="min-width:180px;">
          <label class="form-label" style="margin-bottom:.3rem;">Course</label>
          <select class="form-control" name="course">
            <option value="">All courses</option>
            <?php foreach ($courses as $c): ?>
              <option value="<?= htmlspecialchars($c['course']) ?>" <?= $course_filter === $c['course'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['course']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if ($search || $course_filter): ?>
          <a href="students.php" class="btn btn-ghost">Clear</a>
        <?php endif; ?>
        <a href="add_student.php" class="btn btn-ghost" style="margin-left:auto;">+ Add student</a>
      </form>
    </div>

    <!-- Table -->
    <div class="card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Student ID</th>
              <th>Email</th>
              <th>Course</th>
              <th>Year</th>
              <th>Phone</th>
              <th>Registered</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($students)): ?>
              <tr>
                <td colspan="8" style="text-align:center;padding:3rem;color:var(--ink-soft);">
                  No students found. <a href="add_student.php">Add one?</a>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($students as $s): ?>
              <tr>
                <td><strong><?= htmlspecialchars($s['fullname']) ?></strong></td>
                <td><code><?= htmlspecialchars($s['student_id'] ?? '—') ?></code></td>
                <td style="font-size:.85rem;color:var(--ink-soft);"><?= htmlspecialchars($s['email']) ?></td>
                <td><?= htmlspecialchars($s['course'] ?? '—') ?></td>
                <td><?= $s['year_of_study'] ? 'Year ' . $s['year_of_study'] : '—' ?></td>
                <td style="font-size:.85rem;"><?= htmlspecialchars($s['phone'] ?? '—') ?></td>
                <td style="font-size:.82rem;color:var(--ink-soft);"><?= date('d M Y', strtotime($s['created_at'])) ?></td>
                <td>
                  <div style="display:flex;gap:.4rem;">
                    <a href="edit_student.php?id=<?= $s['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
                    <?php if ($current_user['role'] === 'admin'): ?>
                    <form method="POST" onsubmit="return confirm('Delete this student? This cannot be undone.');">
                      <input type="hidden" name="delete_id" value="<?= $s['id'] ?>">
                      <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<?php layout_foot(); ?>

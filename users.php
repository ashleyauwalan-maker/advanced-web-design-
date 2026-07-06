<?php
require 'auth_guard.php';
require 'connection.php';
require 'layout.php';

require_role('admin');

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $del_id = (int)$_POST['delete_id'];
    if ($del_id !== $current_user['id']) { // cannot delete self
        $stmt = $conn->prepare('DELETE FROM users WHERE id=?');
        $stmt->bind_param('i', $del_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash'] = 'User deleted.';
    }
    header('Location: users.php'); exit();
}

// Handle role change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role_id'])) {
    $rid  = (int)$_POST['change_role_id'];
    $role = in_array($_POST['new_role'] ?? '', ['student','lecturer','admin']) ? $_POST['new_role'] : 'student';
    $stmt = $conn->prepare('UPDATE users SET role=? WHERE id=?');
    $stmt->bind_param('si', $role, $rid);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash'] = 'Role updated.';
    header('Location: users.php'); exit();
}

$users = $conn->query('SELECT u.id, u.fullname, u.email, u.role, u.created_at, s.student_id FROM users u LEFT JOIN students s ON s.user_id=u.id ORDER BY u.created_at DESC')->fetch_all(MYSQLI_ASSOC);

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

layout_head('All Users');
?>

<div class="app-shell">
  <?php include 'sidebar.php'; ?>
  <main class="main-content">
    <div class="page-header">
      <p class="breadcrumb">Home <span>›</span> Users</p>
      <h1>All Users</h1>
      <p><?= count($users) ?> accounts</p>
    </div>

    <?php if ($flash): ?>
      <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div class="card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Name</th><th>Email</th><th>Student ID</th><th>Role</th><th>Joined</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
              <td><strong><?= htmlspecialchars($u['fullname']) ?></strong></td>
              <td style="font-size:.85rem;color:var(--ink-soft);"><?= htmlspecialchars($u['email']) ?></td>
              <td><code><?= htmlspecialchars($u['student_id'] ?? '—') ?></code></td>
              <td>
                <form method="POST" style="display:inline-flex;align-items:center;gap:.4rem;">
                  <input type="hidden" name="change_role_id" value="<?= $u['id'] ?>">
                  <select class="form-control" name="new_role" style="padding:.3rem .5rem;font-size:.8rem;" onchange="this.form.submit()">
                    <?php foreach (['student','lecturer','admin'] as $r): ?>
                      <option value="<?= $r ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </td>
              <td style="font-size:.82rem;color:var(--ink-soft);"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
              <td>
                <div style="display:flex;gap:.4rem;">
                  <a href="edit_student.php?id=<?= $u['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
                  <?php if ($u['id'] !== $current_user['id']): ?>
                  <form method="POST" onsubmit="return confirm('Delete this user permanently?');">
                    <input type="hidden" name="delete_id" value="<?= $u['id'] ?>">
                    <button class="btn btn-danger btn-sm">Delete</button>
                  </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<?php layout_foot(); ?>

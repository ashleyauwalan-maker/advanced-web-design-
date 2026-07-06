<?php
// sidebar.php — shared nav sidebar
// Requires: $current_user array and role_badge() from auth_guard.php

$page = basename($_SERVER['PHP_SELF']);

function nav_link(string $href, string $icon, string $label, string $current): string {
    $active = (basename($href) === $current) ? 'active' : '';
    return '<a href="' . $href . '" class="nav-link ' . $active . '">'
         . '<span class="icon">' . $icon . '</span>' . htmlspecialchars($label)
         . '</a>';
}
?>
<nav class="sidebar">
  <div class="sidebar-logo">
    <div class="mark">UniPortal</div>
    <div class="sub">Student Information System</div>
  </div>

  <div class="sidebar-user">
    <div class="name"><?= htmlspecialchars($current_user['name']) ?></div>
    <?= role_badge($current_user['role']) ?>
  </div>

  <div class="sidebar-nav">
    <div class="nav-section">Main</div>
    <?= nav_link('dashboard.php', '🏠', 'Dashboard', $page) ?>
    <?= nav_link('profile.php',   '👤', 'My Profile', $page) ?>

    <?php if (in_array($current_user['role'], ['admin', 'lecturer'])): ?>
    <div class="nav-section">Management</div>
    <?= nav_link('students.php', '🎓', 'Students', $page) ?>
    <?= nav_link('add_student.php', '➕', 'Add Student', $page) ?>
    <?php endif; ?>

    <?php if ($current_user['role'] === 'admin'): ?>
    <div class="nav-section">Admin</div>
    <?= nav_link('users.php', '👥', 'All Users', $page) ?>
    <?php endif; ?>
  </div>

  <div class="sidebar-bottom">
    <form method="POST" action="logout.php" style="margin:0;">
      <button type="submit" class="logout-btn">
        <span>🚪</span> Sign out
      </button>
    </form>
  </div>
</nav>

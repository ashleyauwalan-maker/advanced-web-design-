<?php
// auth_guard.php — include at top of any protected page
// Usage: require 'auth_guard.php';
// Optional: require_role('admin') to restrict by role

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }

    // Auto-logout after 2 hours of inactivity
    if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > 7200) {
        session_destroy();
        header('Location: login.php?timeout=1');
        exit();
    }

    // Update last activity
    $_SESSION['login_time'] = time();
}

function require_role(string $role): void {
    require_login();
    if ($_SESSION['user_role'] !== $role) {
        header('HTTP/1.1 403 Forbidden');
        echo '<p style="font-family:sans-serif;padding:2rem;">Access denied. This area requires <strong>' . htmlspecialchars($role) . '</strong> privileges.</p>';
        exit();
    }
}

function current_user(): array {
    return [
        'id'   => $_SESSION['user_id']   ?? 0,
        'name' => $_SESSION['user_name'] ?? 'Guest',
        'role' => $_SESSION['user_role'] ?? 'student',
    ];
}

function role_badge(string $role): string {
    $classes = [
        'admin'    => 'badge-admin',
        'lecturer' => 'badge-lecturer',
        'student'  => 'badge-student',
    ];
    $cls = $classes[$role] ?? 'badge-student';
    return '<span class="badge ' . $cls . '">' . ucfirst(htmlspecialchars($role)) . '</span>';
}

require_login();
$current_user = current_user();

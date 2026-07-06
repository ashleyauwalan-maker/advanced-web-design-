# BIT3208 — Student Portal
### CAT Challenge: Complete Authentication Module

A full-stack PHP/MySQL student information system covering **Week 6 (CRUD)** and **Week 7 (Authentication & Sessions)**.

---

## ✅ Features Checklist

| Feature | Status |
|---|---|
| User Registration | ✅ |
| Secure Login (password_hash / password_verify) | ✅ |
| Password Hashing (PASSWORD_DEFAULT / bcrypt) | ✅ |
| Session Management (session_start / session_destroy) | ✅ |
| Protected Dashboard | ✅ |
| Logout Functionality | ✅ |
| CRUD — Create students | ✅ |
| CRUD — Read / search students | ✅ |
| CRUD — Update student records | ✅ |
| CRUD — Delete student records | ✅ |
| Input validation (server-side) | ✅ |
| SQL Injection prevention (prepared statements) | ✅ |
| Role-based access (Student / Lecturer / Admin) | ✅ |
| Session hijacking protection (session_regenerate_id) | ✅ |
| Session timeout (auto-logout after 2 hours) | ✅ |
| Password strength meter (JS) | ✅ |
| Responsive design | ✅ |
| Forgot password page | ✅ (UI only — requires SMTP) |

---

## 🗂 File Structure

```
student-portal/
├── database.sql          # Run this first in phpMyAdmin
├── connection.php        # DB credentials
├── layout.php            # Shared CSS design system + layout helpers
├── auth_guard.php        # Session guard, require_login(), require_role()
├── sidebar.php           # Navigation sidebar (included in all protected pages)
│
├── register.php          # New user registration
├── login.php             # Login form + session creation
├── logout.php            # Session destruction + redirect
├── forgot_password.php   # Password reset UI
│
├── dashboard.php         # Protected home — different view per role
├── profile.php           # Redirect shortcut to edit own profile
├── edit_student.php      # Edit any user (admin) or self (student)
├── students.php          # List/search/delete students (admin/lecturer)
├── add_student.php       # Add new user (admin/lecturer)
├── users.php             # All users + role management (admin only)
│
└── README.md             # This file
```

---

## 🚀 Setup Instructions

### 1. Import the database
Open **phpMyAdmin**, go to **SQL**, and run `database.sql`.

### 2. Configure your connection
Edit `connection.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // your MySQL username
define('DB_PASS', '');          // your MySQL password
define('DB_NAME', 'studentportal');
```

### 3. Place files
Copy the entire `student-portal/` folder into your web server root:
- **XAMPP**: `C:/xampp/htdocs/student-portal/`
- **WAMP**: `C:/wamp/www/student-portal/`
- **Linux**: `/var/www/html/student-portal/`

### 4. Open in browser
```
http://localhost/student-portal/login.php
```

### 5. Default admin login
| Field | Value |
|---|---|
| Email | `admin@portal.ac` |
| Password | `password` |

> ⚠️ Change this password immediately after first login.

---

## 🔐 Security Implementations

### Password Hashing
```php
// Registration — hash before storing
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Login — verify against hash
if (password_verify($input, $stored_hash)) { ... }
```

### Prepared Statements (SQL Injection prevention)
```php
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
```

### Session Protection
```php
session_start();
session_regenerate_id(true);   // Prevent session fixation on login
$_SESSION['user_id'] = $id;
```

### Page Protection
```php
require 'auth_guard.php';      // Redirects to login.php if not authenticated
require_role('admin');          // Adds role check on top of auth check
```

### Session Timeout
```php
// Auto-logout after 2 hours of inactivity
if ((time() - $_SESSION['login_time']) > 7200) {
    session_destroy();
    header('Location: login.php?timeout=1');
}
```

---

## 👥 Role Permissions

| Page | Student | Lecturer | Admin |
|---|---|---|---|
| Dashboard | ✅ (own profile) | ✅ (all stats) | ✅ (all stats) |
| View students | ❌ | ✅ | ✅ |
| Add student | ❌ | ✅ | ✅ |
| Edit student | Own only | Any | Any |
| Delete student | ❌ | ❌ | ✅ |
| Users page | ❌ | ❌ | ✅ |
| Change roles | ❌ | ❌ | ✅ |

---

## 📚 Key Concepts Demonstrated

**Week 6 — Database & CRUD**
- `CREATE DATABASE / CREATE TABLE`
- `INSERT INTO` (add student/user)
- `SELECT * FROM` with `WHERE`, `LIKE`, search filters
- `UPDATE` (edit profile, change role)
- `DELETE FROM` (remove user)

**Week 7 — Authentication & Sessions**
- `password_hash()` / `password_verify()`
- `session_start()` / `$_SESSION` / `session_destroy()`
- `session_regenerate_id(true)` — prevents session fixation
- Role-based access control (RBAC)
- Input validation (server-side)
- SQL injection prevention via prepared statements

---

## 🎓 GitHub Repository
Push your code with:
```bash
git init
git add .
git commit -m "BIT3208 CAT Challenge — Student Portal with Auth"
git remote add origin https://github.com/YOURUSERNAME/BIT3208-CAT-Portal.git
git push -u origin main
```

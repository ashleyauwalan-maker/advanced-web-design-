<?php
// layout.php — shared header, nav, footer helpers
// Usage: include 'layout.php'; then call layout_head($title), layout_nav(), layout_foot()

function layout_head(string $title, bool $auth_page = false): void { ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($title) ?> — UniPortal</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
/* ── Design tokens ───────────────────────────────────────────────────────── */
:root {
  --ink:        #0f1117;
  --ink-soft:   #5a5f72;
  --surface:    #f7f8fc;
  --card:       #ffffff;
  --accent:     #2d5be3;       /* university blue */
  --accent-lt:  #eef1fc;
  --accent-dk:  #1e3fa0;
  --gold:       #c9922f;
  --danger:     #d93025;
  --success:    #1a7f5a;
  --border:     #e3e6ef;
  --radius:     10px;
  --shadow:     0 2px 12px rgba(15,17,23,.08);
  --shadow-md:  0 6px 28px rgba(15,17,23,.12);
}

/* ── Reset & base ────────────────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { font-size: 16px; -webkit-text-size-adjust: 100%; }
body {
  font-family: 'Inter', system-ui, sans-serif;
  background: var(--surface);
  color: var(--ink);
  line-height: 1.6;
  min-height: 100vh;
}
a { color: var(--accent); text-decoration: none; }
a:hover { text-decoration: underline; }
img { max-width: 100%; }

/* ── Typography ──────────────────────────────────────────────────────────── */
h1, h2, h3, h4 {
  font-family: 'DM Serif Display', Georgia, serif;
  line-height: 1.2;
  color: var(--ink);
}
.serif-italic { font-family: 'DM Serif Display', Georgia, serif; font-style: italic; }
code, pre, .mono {
  font-family: 'JetBrains Mono', 'Courier New', monospace;
  font-size: .875em;
}

/* ── Auth layout ─────────────────────────────────────────────────────────── */
.auth-wrap {
  min-height: 100vh;
  display: grid;
  grid-template-columns: 1fr 1fr;
}
.auth-panel {
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 3rem;
}
.auth-brand {
  background: var(--ink);
  color: #fff;
  position: relative;
  overflow: hidden;
}
.auth-brand::before {
  content: '';
  position: absolute;
  inset: 0;
  background:
    radial-gradient(ellipse 80% 60% at 20% 80%, rgba(45,91,227,.45) 0%, transparent 65%),
    radial-gradient(ellipse 60% 80% at 80% 20%, rgba(201,146,47,.3) 0%, transparent 65%);
}
.auth-brand-inner { position: relative; z-index: 1; }
.auth-brand .logo-mark {
  font-family: 'DM Serif Display', serif;
  font-size: 2.5rem;
  letter-spacing: -.02em;
  color: #fff;
  margin-bottom: .25rem;
}
.auth-brand .tagline {
  color: rgba(255,255,255,.6);
  font-size: .95rem;
  margin-bottom: 3rem;
}
.auth-brand .brand-quote {
  font-family: 'DM Serif Display', serif;
  font-style: italic;
  font-size: 1.6rem;
  line-height: 1.35;
  color: rgba(255,255,255,.9);
  max-width: 320px;
  margin-bottom: 1rem;
}
.auth-brand .quote-attr {
  font-size: .8rem;
  color: rgba(255,255,255,.45);
  letter-spacing: .06em;
  text-transform: uppercase;
}
.auth-form-wrap { max-width: 400px; width: 100%; margin: 0 auto; }
.auth-form-wrap h1 { font-size: 1.8rem; margin-bottom: .35rem; }
.auth-form-wrap .sub { color: var(--ink-soft); margin-bottom: 2rem; font-size: .95rem; }

/* ── App shell ───────────────────────────────────────────────────────────── */
.app-shell { display: grid; grid-template-columns: 240px 1fr; min-height: 100vh; }
.sidebar {
  background: var(--ink);
  color: #fff;
  display: flex;
  flex-direction: column;
  padding: 0;
  position: sticky;
  top: 0;
  height: 100vh;
  overflow-y: auto;
}
.sidebar-logo {
  padding: 1.5rem 1.5rem 1rem;
  border-bottom: 1px solid rgba(255,255,255,.08);
}
.sidebar-logo .mark {
  font-family: 'DM Serif Display', serif;
  font-size: 1.4rem;
  color: #fff;
}
.sidebar-logo .sub {
  font-size: .72rem;
  color: rgba(255,255,255,.4);
  letter-spacing: .06em;
  text-transform: uppercase;
  margin-top: .1rem;
}
.sidebar-user {
  padding: 1rem 1.5rem;
  border-bottom: 1px solid rgba(255,255,255,.08);
}
.sidebar-user .name { font-size: .9rem; font-weight: 600; color: #fff; }
.sidebar-user .role-badge {
  display: inline-block;
  font-size: .68rem;
  letter-spacing: .05em;
  text-transform: uppercase;
  background: var(--gold);
  color: var(--ink);
  padding: .1rem .5rem;
  border-radius: 20px;
  font-weight: 600;
  margin-top: .25rem;
}
.sidebar-nav { padding: 1rem 0; flex: 1; }
.nav-section { padding: .5rem 1.5rem .25rem; font-size: .68rem; letter-spacing: .1em; text-transform: uppercase; color: rgba(255,255,255,.3); }
.nav-link {
  display: flex;
  align-items: center;
  gap: .7rem;
  padding: .6rem 1.5rem;
  color: rgba(255,255,255,.65);
  font-size: .9rem;
  transition: all .15s;
}
.nav-link:hover, .nav-link.active {
  background: rgba(255,255,255,.07);
  color: #fff;
  text-decoration: none;
}
.nav-link.active { border-left: 3px solid var(--accent); padding-left: calc(1.5rem - 3px); }
.nav-link .icon { font-size: 1rem; width: 20px; text-align: center; }
.sidebar-bottom {
  padding: 1rem 1.5rem;
  border-top: 1px solid rgba(255,255,255,.08);
}
.logout-btn {
  display: flex; align-items: center; gap: .6rem;
  color: rgba(255,255,255,.5); font-size: .88rem;
  background: none; border: none; cursor: pointer;
  padding: .4rem 0; transition: color .15s;
  width: 100%;
}
.logout-btn:hover { color: #fff; }

/* ── Main content ────────────────────────────────────────────────────────── */
.main-content { padding: 2rem 2.5rem; overflow-y: auto; }
.page-header { margin-bottom: 2rem; }
.page-header h1 { font-size: 1.75rem; }
.page-header p { color: var(--ink-soft); margin-top: .25rem; }
.breadcrumb { font-size: .8rem; color: var(--ink-soft); margin-bottom: .5rem; }
.breadcrumb span { color: var(--ink-soft); margin: 0 .3rem; }

/* ── Cards & panels ──────────────────────────────────────────────────────── */
.card {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 1.5rem;
}
.card-title {
  font-family: 'DM Serif Display', serif;
  font-size: 1.15rem;
  margin-bottom: 1rem;
}
.stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
.stat-card {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 1.25rem 1.5rem;
  box-shadow: var(--shadow);
}
.stat-label { font-size: .78rem; letter-spacing: .06em; text-transform: uppercase; color: var(--ink-soft); margin-bottom: .4rem; }
.stat-value { font-family: 'DM Serif Display', serif; font-size: 2rem; color: var(--ink); }
.stat-card.accent { background: var(--accent); border-color: var(--accent); }
.stat-card.accent .stat-label, .stat-card.accent .stat-value { color: #fff; }

/* ── Forms ───────────────────────────────────────────────────────────────── */
.form-group { margin-bottom: 1.2rem; }
.form-label { display: block; font-size: .875rem; font-weight: 500; margin-bottom: .4rem; color: var(--ink); }
.form-control {
  width: 100%; padding: .65rem .9rem;
  border: 1.5px solid var(--border);
  border-radius: 8px;
  font-size: .95rem;
  font-family: inherit;
  color: var(--ink);
  background: var(--card);
  transition: border-color .15s, box-shadow .15s;
  outline: none;
}
.form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(45,91,227,.12); }
.form-control::placeholder { color: #aab; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
select.form-control { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%235a5f72' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right .8rem center; padding-right: 2.2rem; }
.form-hint { font-size: .78rem; color: var(--ink-soft); margin-top: .3rem; }

/* ── Buttons ─────────────────────────────────────────────────────────────── */
.btn {
  display: inline-flex; align-items: center; gap: .45rem;
  padding: .65rem 1.4rem; border-radius: 8px;
  font-size: .9rem; font-weight: 500; font-family: inherit;
  cursor: pointer; border: none; transition: all .15s;
  text-decoration: none;
}
.btn-primary { background: var(--accent); color: #fff; }
.btn-primary:hover { background: var(--accent-dk); text-decoration: none; color: #fff; }
.btn-ghost { background: transparent; color: var(--accent); border: 1.5px solid var(--border); }
.btn-ghost:hover { background: var(--accent-lt); text-decoration: none; }
.btn-danger { background: var(--danger); color: #fff; }
.btn-danger:hover { background: #b5271e; text-decoration: none; color: #fff; }
.btn-sm { padding: .4rem .9rem; font-size: .82rem; }
.btn-block { width: 100%; justify-content: center; padding: .75rem; font-size: 1rem; }

/* ── Alerts ──────────────────────────────────────────────────────────────── */
.alert { padding: .8rem 1rem; border-radius: 8px; font-size: .9rem; margin-bottom: 1rem; border-left: 4px solid; }
.alert-success { background: #edfaf3; color: #145c3a; border-color: var(--success); }
.alert-error   { background: #fdf0ef; color: #8b1c17; border-color: var(--danger); }
.alert-info    { background: var(--accent-lt); color: var(--accent-dk); border-color: var(--accent); }

/* ── Tables ──────────────────────────────────────────────────────────────── */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: .9rem; }
th { text-align: left; padding: .7rem 1rem; font-size: .75rem; letter-spacing: .06em; text-transform: uppercase; color: var(--ink-soft); border-bottom: 2px solid var(--border); }
td { padding: .75rem 1rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: var(--surface); }
.badge { display: inline-block; padding: .2rem .6rem; border-radius: 20px; font-size: .75rem; font-weight: 600; }
.badge-student  { background: #e8f0fe; color: #1a56db; }
.badge-lecturer { background: #fef3c7; color: #92400e; }
.badge-admin    { background: #fde8e8; color: #9b1c1c; }

/* ── Divider ─────────────────────────────────────────────────────────────── */
.divider { border: none; border-top: 1px solid var(--border); margin: 1.5rem 0; }

/* ── Password strength ───────────────────────────────────────────────────── */
.pw-meter { height: 4px; border-radius: 2px; background: var(--border); margin-top: .4rem; overflow: hidden; }
.pw-meter-bar { height: 100%; border-radius: 2px; transition: width .3s, background .3s; width: 0; }

/* ── Responsive ──────────────────────────────────────────────────────────── */
@media (max-width: 900px) {
  .auth-wrap { grid-template-columns: 1fr; }
  .auth-brand { display: none; }
  .app-shell { grid-template-columns: 1fr; }
  .sidebar { height: auto; position: static; flex-direction: row; flex-wrap: wrap; }
  .main-content { padding: 1.25rem; }
  .form-row { grid-template-columns: 1fr; }
}
</style>
<?php } ?>

<?php
function layout_foot(): void { ?>
</body>
</html>
<?php } ?>

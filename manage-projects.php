<?php
// ============================================================
// BuildPro Construction Co. - Admin: Manage Projects (CRUD)
// BIT3208: Week 6 - READ + UPDATE with search functionality
// ============================================================
require_once __DIR__ . '/../includes/functions.php';
require_admin();

// Week 6: READ with search (SQL LIKE + WHERE)
$search = isset($_GET['search']) ? sanitise($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? sanitise($_GET['status']) : '';

$where = "WHERE 1=1";
if (!empty($search)) {
    $where .= " AND (p.title LIKE '%$search%' OR u.name LIKE '%$search%' OR p.location LIKE '%$search%')";
}
if (!empty($status_filter)) {
    $where .= " AND p.status = '$status_filter'";
}

// Week 6: Complex SELECT with multiple JOINs
$sql = "SELECT p.*, u.name AS client_name, u.email AS client_email,
               s.name AS service_name, c.name AS category_name
        FROM projects p
        JOIN users u     ON p.client_id  = u.id
        JOIN services s  ON p.service_id = s.id
        LEFT JOIN service_categories c ON s.category_id = c.id
        $where
        ORDER BY p.created_at DESC";

$result   = mysqli_query($conn, $sql);
$projects = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Stats (Week 6: SQL COUNT aggregate)
$stats = [
    'total'       => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM projects"))['c'],
    'pending'     => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM projects WHERE status='pending'"))['c'],
    'in_progress' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM projects WHERE status='in_progress'"))['c'],
    'completed'   => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM projects WHERE status='completed'"))['c'],
];

include __DIR__ . '/../includes/header.php';
?>

<h4 class="section-heading mb-4"><i class="bi bi-folder2-open"></i> Manage Projects</h4>

<!-- Stats Strip -->
<div class="row g-3 mb-4">
    <?php foreach ([
        ['Total', $stats['total'],       'primary', '📋'],
        ['Pending', $stats['pending'],   'warning', '⏳'],
        ['In Progress', $stats['in_progress'], 'info', '🔨'],
        ['Completed', $stats['completed'], 'success', '✅'],
    ] as [$label, $val, $color, $icon]): ?>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-left-color:var(--bs-<?= $color ?>);">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small text-uppercase"><?= $label ?></div>
                    <div class="fs-3 fw-bold"><?= $val ?></div>
                </div>
                <div class="stat-icon"><?= $icon ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Search & Filter (Week 6: SQL LIKE search) -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" class="form-control" name="search"
                       placeholder="Search by project title, client or location..."
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="status">
                    <option value="">All Statuses</option>
                    <?php foreach (['pending','quoted','approved','in_progress','completed','cancelled'] as $s): ?>
                    <option value="<?= $s ?>" <?= $status_filter === $s ? 'selected' : '' ?>>
                        <?= ucwords(str_replace('_', ' ', $s)) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Projects Table (Week 6: READ Display) -->
<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Project</th>
                <th>Client</th>
                <th>Service</th>
                <th>Budget Est.</th>
                <th>Status</th>
                <th>Date</th>
                <th>Update Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($projects)): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">No projects found.</td></tr>
            <?php else: ?>
            <?php foreach ($projects as $p): ?>
            <tr>
                <td>
                    <div class="fw-semibold"><?= htmlspecialchars($p['title']) ?></div>
                    <small class="text-muted"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($p['location'] ?: 'N/A') ?></small>
                </td>
                <td>
                    <div><?= htmlspecialchars($p['client_name']) ?></div>
                    <small class="text-muted"><?= htmlspecialchars($p['client_email']) ?></small>
                </td>
                <td>
                    <small><?= htmlspecialchars($p['service_name']) ?></small><br>
                    <span class="category-badge"><?= htmlspecialchars($p['category_name'] ?? '') ?></span>
                </td>
                <td><?= $p['budget_estimate'] ? format_currency($p['budget_estimate']) : '<span class="text-muted">TBD</span>' ?></td>
                <td><?= status_badge($p['status']) ?></td>
                <td><small><?= format_date($p['created_at']) ?></small></td>
                <!-- Week 6: UPDATE - inline status change form -->
                <td>
                    <form method="POST" action="update-project.php" class="d-flex gap-1">
                        <input type="hidden" name="project_id" value="<?= $p['id'] ?>">
                        <select name="status" class="form-select form-select-sm" style="width:130px;">
                            <?php foreach (['pending','quoted','approved','in_progress','completed','cancelled'] as $s): ?>
                            <option value="<?= $s ?>" <?= $p['status']===$s?'selected':'' ?>>
                                <?= ucwords(str_replace('_',' ',$s)) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">✓</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
// ============================================================
// BuildPro Construction Co. - Admin: Manage Services
// BIT3208: Week 6 - Full CRUD Operations
// Demonstrates: CREATE, READ, UPDATE, DELETE on services table
// ============================================================
require_once __DIR__ . '/../includes/functions.php';
require_admin(); // Week 7: Role-based access protection

$action  = $_GET['action'] ?? 'list';
$edit_id = (int)($_GET['id'] ?? 0);
$errors  = [];
$success = '';

// ── CREATE / UPDATE (Week 6: INSERT & UPDATE) ─────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = sanitise($_POST['name']        ?? '');
    $description = sanitise($_POST['description'] ?? '');
    $category_id = (int)($_POST['category_id']   ?? 0);
    $base_price  = (float)($_POST['base_price']  ?? 0);
    $unit        = sanitise($_POST['unit']        ?? 'per project');
    $duration    = (int)($_POST['duration_days'] ?? 30);
    $post_id     = (int)($_POST['service_id']    ?? 0);

    // Server-side validation (Week 6: input validation)
    if (strlen($name) < 3)    $errors[] = 'Service name must be at least 3 characters.';
    if ($base_price <= 0)     $errors[] = 'Base price must be greater than zero.';
    if ($category_id <= 0)    $errors[] = 'Please select a category.';

    if (empty($errors)) {
        if ($post_id > 0) {
            // Week 6: UPDATE existing service
            $sql = "UPDATE services
                    SET name='$name', description='$description',
                        category_id=$category_id, base_price=$base_price,
                        unit='$unit', duration_days=$duration
                    WHERE id=$post_id";
            $msg = 'Service updated successfully!';
        } else {
            // Week 6: CREATE (INSERT) new service
            $sql = "INSERT INTO services (category_id, name, description, base_price, unit, duration_days)
                    VALUES ($category_id, '$name', '$description', $base_price, '$unit', $duration)";
            $msg = 'New service added successfully!';
        }

        if (mysqli_query($conn, $sql)) {
            set_flash('success', $msg);
            header('Location: ' . SITE_URL . '/admin/manage-services.php');
            exit();
        } else {
            $errors[] = 'Database error: ' . mysqli_error($conn);
        }
    }
}

// ── DELETE (Week 6: DELETE operation) ─────────────────────
if ($action === 'delete' && $edit_id > 0) {
    // Safety check: don't delete if active projects reference this service
    $check = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) c FROM projects WHERE service_id=$edit_id")
    );
    if ($check['c'] > 0) {
        set_flash('error', 'Cannot delete — this service has active projects linked to it.');
    } else {
        mysqli_query($conn, "DELETE FROM services WHERE id=$edit_id");
        set_flash('success', 'Service deleted successfully.');
    }
    header('Location: ' . SITE_URL . '/admin/manage-services.php');
    exit();
}

// ── READ: Fetch for edit form ──────────────────────────────
$edit_service = null;
if ($action === 'edit' && $edit_id > 0) {
    $res = mysqli_query($conn, "SELECT * FROM services WHERE id=$edit_id LIMIT 1");
    $edit_service = mysqli_fetch_assoc($res);
}

// Week 6: READ - fetch all services with category JOIN
$services_result = mysqli_query($conn,
    "SELECT s.*, c.name AS category_name
     FROM services s
     LEFT JOIN service_categories c ON s.category_id = c.id
     ORDER BY c.name, s.name");

// Fetch categories for dropdown
$cats_result = mysqli_query($conn, "SELECT * FROM service_categories ORDER BY name");
$categories  = mysqli_fetch_all($cats_result, MYSQLI_ASSOC);

include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="section-heading mb-0">
        <i class="bi bi-gear"></i>
        <?= ($action === 'edit') ? 'Edit Service' : 'Manage Services' ?>
    </h4>
    <?php if ($action === 'list'): ?>
    <a href="?action=add" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add New Service
    </a>
    <?php endif; ?>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <?php foreach ($errors as $e): ?>
        <div><i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- ── ADD / EDIT FORM (Week 6: CREATE & UPDATE) ─────────── -->
<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">
            <?= $action === 'edit' ? 'Edit Service Details' : 'Add New Construction Service' ?>
        </h5>
        <form method="POST">
            <?php if ($edit_service): ?>
            <input type="hidden" name="service_id" value="<?= $edit_service['id'] ?>">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Service Name *</label>
                    <input type="text" class="form-control" name="name" required
                           value="<?= htmlspecialchars($edit_service['name'] ?? $_POST['name'] ?? '') ?>"
                           placeholder="e.g. 3-Bedroom Bungalow Construction">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Category *</label>
                    <select class="form-select" name="category_id" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"
                            <?= ($edit_service['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea class="form-control" name="description" rows="3"
                              placeholder="Describe what this service includes..."
                    ><?= htmlspecialchars($edit_service['description'] ?? '') ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Base Price (KES) *</label>
                    <input type="number" class="form-control" name="base_price" step="0.01" required
                           value="<?= $edit_service['base_price'] ?? '' ?>"
                           placeholder="0.00">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Unit</label>
                    <input type="text" class="form-control" name="unit"
                           value="<?= htmlspecialchars($edit_service['unit'] ?? 'per project') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Estimated Duration (Days)</label>
                    <input type="number" class="form-control" name="duration_days"
                           value="<?= $edit_service['duration_days'] ?? 30 ?>">
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i>
                    <?= $action === 'edit' ? 'Update Service' : 'Save Service' ?>
                </button>
                <a href="manage-services.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- ── READ: Services Table (Week 6: SELECT + JOIN) ─────── -->
<?php if ($action === 'list'): ?>
<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Service Name</th>
                <th>Category</th>
                <th>Base Price</th>
                <th>Duration</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($services_result) === 0): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No services found.</td></tr>
            <?php else: ?>
            <?php $i = 1; while ($svc = mysqli_fetch_assoc($services_result)): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td class="fw-semibold"><?= htmlspecialchars($svc['name']) ?></td>
                <td><span class="category-badge"><?= htmlspecialchars($svc['category_name'] ?? '-') ?></span></td>
                <td><?= format_currency($svc['base_price']) ?></td>
                <td><?= $svc['duration_days'] ?> days</td>
                <td>
                    <div class="d-flex gap-1">
                        <!-- EDIT link (Week 6: UPDATE trigger) -->
                        <a href="?action=edit&id=<?= $svc['id'] ?>"
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <!-- DELETE link (Week 6: DELETE trigger) -->
                        <a href="?action=delete&id=<?= $svc['id'] ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this service? This cannot be undone.')">
                            <i class="bi bi-trash3"></i> Delete
                        </a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

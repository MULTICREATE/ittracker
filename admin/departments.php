<?php
// ============================================================
// Department Management
// File: admin/departments.php
// ============================================================
require_once '../includes/config.php';
requireLogin();
$page_title = 'Departments';

$success = $error = '';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM departments WHERE id=$id")) $success = 'Department deleted.';
    else $error = 'Cannot delete — may have employees assigned.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = intval($_POST['id'] ?? 0);
    $name = sanitize($_POST['department_name']);
    if (empty($name)) { $error = 'Name required.'; }
    elseif ($id > 0) {
        $stmt = $conn->prepare("UPDATE departments SET department_name=? WHERE id=?");
        $stmt->bind_param('si', $name, $id);
        if ($stmt->execute()) $success = 'Updated.';
        else $error = $conn->error;
    } else {
        $stmt = $conn->prepare("INSERT INTO departments (department_name) VALUES (?)");
        $stmt->bind_param('s', $name);
        if ($stmt->execute()) $success = 'Department added.';
        else $error = $conn->error;
    }
}

$departments = $conn->query("SELECT d.*, COUNT(e.id) as emp_count FROM departments d LEFT JOIN employees e ON d.id=e.department_id GROUP BY d.id ORDER BY d.department_name");

$edit = ['id'=>'','department_name'=>''];
if (isset($_GET['edit'])) {
    $res = $conn->query("SELECT * FROM departments WHERE id=".intval($_GET['edit']));
    if ($res->num_rows) $edit = $res->fetch_assoc();
}

include '../includes/header.php';
?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left"><div class="topbar-title">Department Management</div></div>
        <div class="topbar-right">
            <div class="topbar-admin">
                <div class="avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 2)) ?></div>
                <?= htmlspecialchars($_SESSION['admin_name']) ?>
            </div>
        </div>
    </div>

    <div class="page-content">
        <?php if ($success): ?><div class="alert alert-success alert-auto-dismiss"><?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-building"></i> <?= $edit['id'] ? 'Edit' : 'Add' ?> Department</div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $edit['id'] ?>">
                            <div class="mb-3">
                                <label class="form-label">Department Name <span class="text-danger">*</span></label>
                                <input type="text" name="department_name" class="form-control"
                                       value="<?= htmlspecialchars($edit['department_name']) ?>"
                                       placeholder="e.g. Information Technology" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-1"></i><?= $edit['id'] ? 'Update' : 'Add Department' ?>
                            </button>
                            <?php if ($edit['id']): ?>
                                <a href="departments.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header"><i class="fas fa-list"></i> All Departments</div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr><th>#</th><th>Department Name</th><th>Employees</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php $i=1; while ($d = $departments->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td style="font-weight:500;"><?= htmlspecialchars($d['department_name']) ?></td>
                                    <td><span class="badge bg-secondary"><?= $d['emp_count'] ?> employees</span></td>
                                    <td>
                                        <a href="departments.php?edit=<?= $d['id'] ?>" class="btn btn-sm btn-outline-primary btn-action"><i class="fas fa-edit"></i></a>
                                        <a href="departments.php?delete=<?= $d['id'] ?>"
                                           class="btn btn-sm btn-outline-danger btn-action ms-1"
                                           data-confirm="Delete department '<?= htmlspecialchars($d['department_name']) ?>'?">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

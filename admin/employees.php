<?php
// ============================================================
// Employee Management
// File: admin/employees.php
// ============================================================
require_once '../includes/config.php';
requireLogin();
$page_title = 'Employees';

$success = $error = '';

// Handle delete
if (isset($_GET['delete'])) {
    $del = intval($_GET['delete']);
    if ($conn->query("DELETE FROM employees WHERE id=$del")) $success = 'Employee deleted.';
    else $error = 'Cannot delete employee — they may have issue records.';
}

// Handle POST (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = intval($_POST['id'] ?? 0);
    $name         = sanitize($_POST['employee_name']);
    $emp_id       = sanitize($_POST['employee_id']);
    $dept         = intval($_POST['department_id']);
    $designation  = sanitize($_POST['designation']);
    $email        = sanitize($_POST['email']);
    $phone        = sanitize($_POST['phone']);
    $status       = sanitize($_POST['status']);

    if (empty($name)) {
        $error = 'Employee name is required.';
    } else {
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE employees SET employee_name=?,employee_id=?,department_id=?,designation=?,email=?,phone=?,status=? WHERE id=?");
            $stmt->bind_param('ssissssi', $name,$emp_id,$dept,$designation,$email,$phone,$status,$id);
        } else {
            $stmt = $conn->prepare("INSERT INTO employees (employee_name,employee_id,department_id,designation,email,phone,status) VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param('ssissss', $name,$emp_id,$dept,$designation,$email,$phone,$status);
        }
        if ($stmt->execute()) $success = $id > 0 ? 'Employee updated.' : 'Employee added.';
        else $error = 'Error: ' . $conn->error;
    }
}

$departments = $conn->query("SELECT * FROM departments ORDER BY department_name");
$employees   = $conn->query("SELECT e.*,d.department_name FROM employees e LEFT JOIN departments d ON e.department_id=d.id ORDER BY e.employee_name");

// Load edit
$edit_emp = ['id'=>'','employee_name'=>'','employee_id'=>'','department_id'=>'','designation'=>'','email'=>'','phone'=>'','status'=>'Active'];
if (isset($_GET['edit'])) {
    $res = $conn->query("SELECT * FROM employees WHERE id=".intval($_GET['edit']));
    if ($res->num_rows) $edit_emp = $res->fetch_assoc();
}

include '../includes/header.php';
?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <div class="topbar-title">Employee Management</div>
        </div>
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
            <!-- Add/Edit Form -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-user-plus"></i>
                        <?= !empty($edit_emp['id']) ? 'Edit Employee' : 'Add Employee' ?>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $edit_emp['id'] ?>">
                            <div class="mb-3">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="employee_name" class="form-control"
                                       value="<?= htmlspecialchars($edit_emp['employee_name']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Employee ID</label>
                                <input type="text" name="employee_id" class="form-control"
                                       value="<?= htmlspecialchars($edit_emp['employee_id']) ?>"
                                       placeholder="e.g. EMP001">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Department</label>
                                <select name="department_id" class="form-select">
                                    <option value="">-- Select --</option>
                                    <?php $departments->data_seek(0); while ($d = $departments->fetch_assoc()): ?>
                                        <option value="<?= $d['id'] ?>" <?= $edit_emp['department_id']==$d['id']?'selected':'' ?>>
                                            <?= htmlspecialchars($d['department_name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Designation</label>
                                <input type="text" name="designation" class="form-control"
                                       value="<?= htmlspecialchars($edit_emp['designation']) ?>"
                                       placeholder="e.g. IT Manager">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control"
                                       value="<?= htmlspecialchars($edit_emp['email']) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control"
                                       value="<?= htmlspecialchars($edit_emp['phone']) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option <?= $edit_emp['status']=='Active'?'selected':'' ?>>Active</option>
                                    <option <?= $edit_emp['status']=='Inactive'?'selected':'' ?>>Inactive</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-1"></i>
                                <?= !empty($edit_emp['id']) ? 'Update' : 'Add Employee' ?>
                            </button>
                            <?php if (!empty($edit_emp['id'])): ?>
                                <a href="employees.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Employees Table -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-users"></i> Employees (<?= $employees->num_rows ?>)
                        <div class="ms-auto">
                            <input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Filter..." style="width:160px;">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>ID</th>
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($employees->num_rows > 0): ?>
                                    <?php while ($emp = $employees->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight:600;"><?= htmlspecialchars($emp['employee_name']) ?></div>
                                            <div style="font-size:11px;color:#888;"><?= htmlspecialchars($emp['email'] ?? '') ?></div>
                                        </td>
                                        <td style="font-family:monospace;font-size:12px;"><?= htmlspecialchars($emp['employee_id'] ?? '—') ?></td>
                                        <td><?= htmlspecialchars($emp['department_name'] ?? '—') ?></td>
                                        <td><?= htmlspecialchars($emp['designation'] ?? '—') ?></td>
                                        <td><?= statusBadge($emp['status']) ?></td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="employees.php?edit=<?= $emp['id'] ?>" class="btn btn-sm btn-outline-primary btn-action"><i class="fas fa-edit"></i></a>
                                                <a href="employees.php?delete=<?= $emp['id'] ?>"
                                                   class="btn btn-sm btn-outline-danger btn-action"
                                                   data-confirm="Delete employee '<?= htmlspecialchars($emp['employee_name']) ?>'?">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center text-muted py-4">No employees found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

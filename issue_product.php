<?php
// ============================================================
// Issue Product to Employee
// File: issue_product.php
// ============================================================
require_once 'includes/config.php';
requireLogin();
$page_title = 'Issue Product';

$success = $error = '';

// Pre-select product if coming from search/product list
$preselect_product = intval($_GET['product_id'] ?? 0);

// Fetch available products
$available_products = $conn->query("SELECT id, product_name, snid, serial_number FROM products WHERE status='Available' ORDER BY product_name");

// Fetch all employees
$employees = $conn->query("SELECT e.id, e.employee_name, e.employee_id, e.designation, d.department_name FROM employees e LEFT JOIN departments d ON e.department_id=d.id WHERE e.status='Active' ORDER BY e.employee_name");

// Fetch departments
$departments = $conn->query("SELECT * FROM departments ORDER BY department_name");

// Fetch floors
$floors = $conn->query("SELECT * FROM floors ORDER BY floor_name");

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id   = intval($_POST['product_id']);
    $employee_id  = intval($_POST['employee_id']);
    $department_id= intval($_POST['department_id']);
    $floor_id     = intval($_POST['floor_id']);
    $location     = sanitize($_POST['location']);
    $approved_by  = sanitize($_POST['approved_by']);
    $issue_date   = sanitize($_POST['issue_date']);
    $exp_return   = sanitize($_POST['expected_return_date']);
    $purpose      = sanitize($_POST['purpose']);
    $remarks      = sanitize($_POST['remarks']);

    if (!$product_id || !$employee_id || !$issue_date) {
        $error = 'Product, Employee, and Issue Date are required.';
    } else {
        // Check product is still available
        $check = $conn->query("SELECT status FROM products WHERE id=$product_id")->fetch_assoc();
        if ($check['status'] !== 'Available') {
            $error = 'This product is not available for issue. Current status: ' . $check['status'];
        } else {
            // Insert issue record
            $stmt = $conn->prepare("INSERT INTO product_issue (product_id,employee_id,department_id,floor_id,location,approved_by,issue_date,expected_return_date,status,purpose,remarks,issued_by) VALUES (?,?,?,?,?,?,?,?,'Issued',?,?,?)");
            $stmt->bind_param('iiiissssssi', $product_id,$employee_id,$department_id,$floor_id,$location,$approved_by,$issue_date,$exp_return,$purpose,$remarks,$_SESSION['admin_id']);
            if ($stmt->execute()) {
                // Update product status
                $conn->query("UPDATE products SET status='In Use' WHERE id=$product_id");
                // Log history
                $conn->query("INSERT INTO product_history (product_id,action,action_detail,employee_id,performed_by) VALUES ($product_id,'Issued','Issued to employee ID $employee_id',$employee_id,'{$_SESSION['admin_name']}')");
                $success = 'Product issued successfully!';
                $preselect_product = 0;
            } else {
                $error = 'Failed to issue product: ' . $conn->error;
            }
        }
    }
    // Re-fetch available products
    $available_products = $conn->query("SELECT id, product_name, snid, serial_number FROM products WHERE status='Available' ORDER BY product_name");
}

include 'includes/header.php';
?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <div class="topbar-title">Issue Product</div>
        </div>
        <div class="topbar-right">
            <div class="topbar-admin">
                <div class="avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 2)) ?></div>
                <?= htmlspecialchars($_SESSION['admin_name']) ?>
            </div>
        </div>
    </div>

    <div class="page-content">
        <?php if ($success): ?>
            <div class="alert alert-success alert-auto-dismiss">
                <i class="fas fa-check-circle me-2"></i><?= $success ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-auto-dismiss">
                <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
            </div>
        <?php endif; ?>

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header"><i class="fas fa-share-square"></i> Issue Product to Employee</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Select Product <span class="text-danger">*</span></label>
                                    <select name="product_id" class="form-select" required>
                                        <option value="">-- Select Available Product --</option>
                                        <?php while ($p = $available_products->fetch_assoc()): ?>
                                            <option value="<?= $p['id'] ?>" <?= $p['id']==$preselect_product?'selected':'' ?>>
                                                <?= htmlspecialchars($p['product_name']) ?> (<?= $p['snid'] ?>)
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Issue Date <span class="text-danger">*</span></label>
                                    <input type="date" name="issue_date" class="form-control"
                                           value="<?= date('Y-m-d') ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Employee <span class="text-danger">*</span></label>
                                    <select name="employee_id" class="form-select" required>
                                        <option value="">-- Select Employee --</option>
                                        <?php while ($e = $employees->fetch_assoc()): ?>
                                            <option value="<?= $e['id'] ?>">
                                                <?= htmlspecialchars($e['employee_name']) ?> (<?= $e['employee_id'] ?>) — <?= htmlspecialchars($e['designation'] ?? '') ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Department</label>
                                    <select name="department_id" class="form-select">
                                        <option value="">-- Select Department --</option>
                                        <?php $departments->data_seek(0); while ($d = $departments->fetch_assoc()): ?>
                                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Floor</label>
                                    <select name="floor_id" class="form-select">
                                        <option value="">-- Select Floor --</option>
                                        <?php $floors->data_seek(0); while ($f = $floors->fetch_assoc()): ?>
                                            <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['floor_name']) ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Location / Desk</label>
                                    <input type="text" name="location" class="form-control"
                                           placeholder="e.g. IT Dept - Workstation A, Desk 12">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Approved By</label>
                                    <input type="text" name="approved_by" class="form-control"
                                           placeholder="Manager / HOD name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Expected Return Date</label>
                                    <input type="date" name="expected_return_date" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Purpose</label>
                                    <input type="text" name="purpose" class="form-control"
                                           placeholder="e.g. Daily work use, Project XYZ">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Remarks</label>
                                    <input type="text" name="remarks" class="form-control"
                                           placeholder="Any additional notes">
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-info text-white px-4">
                                        <i class="fas fa-share-square me-2"></i>Issue Product
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-info-circle"></i> Currently Issued</div>
                    <div class="card-body p-0">
                        <?php
                        $issued = $conn->query("
                            SELECT p.product_name, p.snid, e.employee_name, pi.issue_date
                            FROM product_issue pi
                            JOIN products p ON pi.product_id=p.id
                            JOIN employees e ON pi.employee_id=e.id
                            WHERE pi.status='Issued'
                            ORDER BY pi.issue_date DESC LIMIT 10
                        ");
                        if ($issued->num_rows > 0):
                            while ($i = $issued->fetch_assoc()):
                        ?>
                        <div class="d-flex align-items-center gap-3 p-3 border-bottom" style="font-size:12px;">
                            <div style="flex:1;min-width:0;">
                                <div style="font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    <?= htmlspecialchars($i['product_name']) ?>
                                </div>
                                <div class="text-muted"><?= htmlspecialchars($i['snid']) ?> → <?= htmlspecialchars($i['employee_name']) ?></div>
                            </div>
                            <div style="color:#999;white-space:nowrap;"><?= formatDate($i['issue_date']) ?></div>
                        </div>
                        <?php endwhile; else: ?>
                        <div class="p-4 text-center text-muted" style="font-size:13px;">No items currently issued.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

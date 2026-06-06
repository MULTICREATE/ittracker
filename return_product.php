<?php
// ============================================================
// Return Product
// File: return_product.php
// ============================================================
require_once 'includes/config.php';
requireLogin();
$page_title = 'Return Product';

$success = $error = '';

// Fetch currently issued items
$issued_items = $conn->query("
    SELECT pi.id, pi.issue_date, pi.location,
           p.id as product_id, p.product_name, p.snid,
           e.employee_name, e.employee_id as emp_code,
           d.department_name
    FROM product_issue pi
    JOIN products p ON pi.product_id = p.id
    JOIN employees e ON pi.employee_id = e.id
    LEFT JOIN departments d ON pi.department_id = d.id
    WHERE pi.status = 'Issued'
    ORDER BY p.product_name
");

// Handle return
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $issue_id   = intval($_POST['issue_id']);
    $return_date= sanitize($_POST['return_date']);
    $new_status = sanitize($_POST['new_status']); // Available or Repair
    $remarks    = sanitize($_POST['remarks']);

    if (!$issue_id || !$return_date) {
        $error = 'Issue record and return date are required.';
    } else {
        // Get issue details
        $iss = $conn->query("SELECT * FROM product_issue WHERE id=$issue_id")->fetch_assoc();
        if (!$iss) {
            $error = 'Invalid issue record.';
        } else {
            // Update issue record
            $stmt = $conn->prepare("UPDATE product_issue SET status='Returned', return_date=?, remarks=CONCAT(IFNULL(remarks,''),' | Return: ',?) WHERE id=?");
            $stmt->bind_param('ssi', $return_date, $remarks, $issue_id);
            $stmt->execute();

            // Update product status
            $pid = $iss['product_id'];
            $conn->query("UPDATE products SET status='$new_status' WHERE id=$pid");

            // Log history
            $conn->query("INSERT INTO product_history (product_id,action,action_detail,performed_by) VALUES ($pid,'Returned','Product returned on $return_date','{$_SESSION['admin_name']}')");

            $success = 'Product return recorded successfully!';
            // Re-fetch
            $issued_items = $conn->query("
                SELECT pi.id, pi.issue_date, pi.location,
                       p.id as product_id, p.product_name, p.snid,
                       e.employee_name, e.employee_id as emp_code,
                       d.department_name
                FROM product_issue pi
                JOIN products p ON pi.product_id = p.id
                JOIN employees e ON pi.employee_id = e.id
                LEFT JOIN departments d ON pi.department_id = d.id
                WHERE pi.status = 'Issued'
                ORDER BY p.product_name
            ");
        }
    }
}

include 'includes/header.php';
?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <div class="topbar-title">Return Product</div>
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
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="row g-3">
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header"><i class="fas fa-undo-alt"></i> Process Return</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Select Issued Item <span class="text-danger">*</span></label>
                                <select name="issue_id" class="form-select" required>
                                    <option value="">-- Select Item to Return --</option>
                                    <?php $issued_items->data_seek(0); while ($item = $issued_items->fetch_assoc()): ?>
                                        <option value="<?= $item['id'] ?>">
                                            <?= htmlspecialchars($item['product_name']) ?> (<?= $item['snid'] ?>) → <?= htmlspecialchars($item['employee_name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Return Date <span class="text-danger">*</span></label>
                                <input type="date" name="return_date" class="form-control"
                                       value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Returned Condition</label>
                                <select name="new_status" class="form-select">
                                    <option value="Available">Available (Good condition)</option>
                                    <option value="Repair">Repair (Needs repair)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Remarks</label>
                                <textarea name="remarks" class="form-control" rows="2"
                                          placeholder="Condition notes, damage, etc."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-undo-alt me-2"></i>Process Return
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-list"></i> Currently Issued Items (<?= $issued_items->num_rows ?>)
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>SNID</th>
                                    <th>Issued To</th>
                                    <th>Department</th>
                                    <th>Issue Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $issued_items->data_seek(0); ?>
                                <?php if ($issued_items->num_rows > 0): ?>
                                    <?php while ($item = $issued_items->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                                        <td><span class="snid-tag"><?= htmlspecialchars($item['snid']) ?></span></td>
                                        <td><?= htmlspecialchars($item['employee_name']) ?></td>
                                        <td><?= htmlspecialchars($item['department_name'] ?? 'N/A') ?></td>
                                        <td><?= formatDate($item['issue_date']) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">No items currently issued.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

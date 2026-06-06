<?php
// ============================================================
// Product History / Movement Log
// File: admin/history.php
// ============================================================
require_once '../includes/config.php';
requireLogin();
$page_title = 'Product History';

// Filters
$f_product  = sanitize($_GET['product'] ?? '');
$f_employee = sanitize($_GET['employee'] ?? '');
$f_status   = sanitize($_GET['status'] ?? '');
$f_from     = sanitize($_GET['from'] ?? '');
$f_to       = sanitize($_GET['to'] ?? '');

$where = 'WHERE 1=1';
if ($f_product)  $where .= " AND (p.product_name LIKE '%$f_product%' OR p.snid LIKE '%$f_product%')";
if ($f_employee) $where .= " AND e.employee_name LIKE '%$f_employee%'";
if ($f_status)   $where .= " AND pi.status='$f_status'";
if ($f_from)     $where .= " AND pi.issue_date >= '$f_from'";
if ($f_to)       $where .= " AND pi.issue_date <= '$f_to'";

$history = $conn->query("
    SELECT pi.*,
           p.product_name, p.snid, p.serial_number,
           e.employee_name, e.employee_id as emp_code,
           d.department_name,
           f.floor_name
    FROM product_issue pi
    JOIN products p ON pi.product_id = p.id
    JOIN employees e ON pi.employee_id = e.id
    LEFT JOIN departments d ON pi.department_id = d.id
    LEFT JOIN floors f ON pi.floor_id = f.id
    $where
    ORDER BY pi.created_at DESC
");

include '../includes/header.php';
?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left"><div class="topbar-title">Product Movement History</div></div>
        <div class="topbar-right">
            <a href="reports.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-chart-bar me-1"></i>Reports
            </a>
            <div class="topbar-admin">
                <div class="avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 2)) ?></div>
                <?= htmlspecialchars($_SESSION['admin_name']) ?>
            </div>
        </div>
    </div>

    <div class="page-content">
        <!-- Filter Card -->
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-filter"></i> Filter Records</div>
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label" style="font-size:11px;">Product / SNID</label>
                        <input type="text" name="product" class="form-control form-control-sm" value="<?= htmlspecialchars($f_product) ?>" placeholder="Product name or SNID">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" style="font-size:11px;">Employee</label>
                        <input type="text" name="employee" class="form-control form-control-sm" value="<?= htmlspecialchars($f_employee) ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" style="font-size:11px;">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option <?= $f_status=='Issued'?'selected':'' ?>>Issued</option>
                            <option <?= $f_status=='Returned'?'selected':'' ?>>Returned</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" style="font-size:11px;">From Date</label>
                        <input type="date" name="from" class="form-control form-control-sm" value="<?= $f_from ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" style="font-size:11px;">To Date</label>
                        <input type="date" name="to" class="form-control form-control-sm" value="<?= $f_to ?>">
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                    </div>
                    <div>
                        <a href="history.php" class="btn btn-sm btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-history"></i>
                Issue / Return Records (<?= $history->num_rows ?>)
                <button onclick="window.print()" class="btn btn-sm btn-outline-secondary ms-auto no-print">
                    <i class="fas fa-print me-1"></i>Print
                </button>
            </div>
            <div class="table-responsive">
                <table class="table" id="historyTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>SNID</th>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Floor</th>
                            <th>Location</th>
                            <th>Approved By</th>
                            <th>Issue Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($history->num_rows > 0): ?>
                            <?php $i=1; while ($h = $history->fetch_assoc()): ?>
                            <tr>
                                <td style="color:#999;"><?= $i++ ?></td>
                                <td>
                                    <div style="font-weight:600;"><?= htmlspecialchars($h['product_name']) ?></div>
                                </td>
                                <td><span class="snid-tag"><?= htmlspecialchars($h['snid']) ?></span></td>
                                <td>
                                    <div><?= htmlspecialchars($h['employee_name']) ?></div>
                                    <div style="font-size:11px;color:#888;"><?= htmlspecialchars($h['emp_code'] ?? '') ?></div>
                                </td>
                                <td><?= htmlspecialchars($h['department_name'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($h['floor_name'] ?? '—') ?></td>
                                <td style="font-size:12px;"><?= htmlspecialchars($h['location'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($h['approved_by'] ?? '—') ?></td>
                                <td><?= formatDate($h['issue_date']) ?></td>
                                <td><?= $h['return_date'] ? formatDate($h['return_date']) : '<span class="text-muted">—</span>' ?></td>
                                <td><?= statusBadge($h['status']) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="11">
                                <div class="empty-state">
                                    <i class="fas fa-history"></i>
                                    <h4>No history records found</h4>
                                </div>
                            </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

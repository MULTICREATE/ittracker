<?php
// ============================================================
// Reports
// File: admin/reports.php
// ============================================================
require_once '../includes/config.php';
requireLogin();
$page_title = 'Reports';

// Stats
$stats = [
    'total'     => $conn->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'],
    'available' => $conn->query("SELECT COUNT(*) c FROM products WHERE status='Available'")->fetch_assoc()['c'],
    'in_use'    => $conn->query("SELECT COUNT(*) c FROM products WHERE status='In Use'")->fetch_assoc()['c'],
    'repair'    => $conn->query("SELECT COUNT(*) c FROM products WHERE status='Repair'")->fetch_assoc()['c'],
    'retired'   => $conn->query("SELECT COUNT(*) c FROM products WHERE status='Retired'")->fetch_assoc()['c'],
];

// By category
$by_category = $conn->query("SELECT category, COUNT(*) as cnt FROM products GROUP BY category ORDER BY cnt DESC");

// By department (currently in use)
$by_dept = $conn->query("
    SELECT d.department_name, COUNT(*) as cnt
    FROM product_issue pi
    JOIN departments d ON pi.department_id = d.id
    WHERE pi.status = 'Issued'
    GROUP BY d.id ORDER BY cnt DESC
");

// Top employees with most items
$top_emp = $conn->query("
    SELECT e.employee_name, e.employee_id as emp_code, COUNT(*) as cnt
    FROM product_issue pi
    JOIN employees e ON pi.employee_id = e.id
    WHERE pi.status = 'Issued'
    GROUP BY e.id ORDER BY cnt DESC LIMIT 10
");

// Recent returns
$returns = $conn->query("
    SELECT pi.return_date, p.product_name, p.snid, e.employee_name
    FROM product_issue pi
    JOIN products p ON pi.product_id=p.id
    JOIN employees e ON pi.employee_id=e.id
    WHERE pi.status='Returned'
    ORDER BY pi.return_date DESC LIMIT 10
");

include '../includes/header.php';
?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left"><div class="topbar-title">Reports & Analytics</div></div>
        <div class="topbar-right">
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary no-print">
                <i class="fas fa-print me-1"></i>Print Report
            </button>
            <div class="topbar-admin">
                <div class="avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 2)) ?></div>
                <?= htmlspecialchars($_SESSION['admin_name']) ?>
            </div>
        </div>
    </div>

    <div class="page-content">
        <!-- Summary Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4 col-lg-2-4">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-boxes"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?= $stats['total'] ?></div>
                        <div class="stat-label">Total Assets</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2-4">
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-check"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?= $stats['available'] ?></div>
                        <div class="stat-label">Available</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2-4">
                <div class="stat-card">
                    <div class="stat-icon cyan"><i class="fas fa-laptop"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?= $stats['in_use'] ?></div>
                        <div class="stat-label">In Use</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2-4">
                <div class="stat-card">
                    <div class="stat-icon yellow"><i class="fas fa-tools"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?= $stats['repair'] ?></div>
                        <div class="stat-label">In Repair</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2-4">
                <div class="stat-card">
                    <div class="stat-icon red"><i class="fas fa-ban"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?= $stats['retired'] ?></div>
                        <div class="stat-label">Retired</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <!-- By Category -->
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-tags"></i> Assets by Category</div>
                    <div class="card-body p-0">
                        <?php
                        $total = max($stats['total'], 1);
                        while ($cat = $by_category->fetch_assoc()):
                            $pct = round(($cat['cnt'] / $total) * 100);
                        ?>
                        <div class="p-3 border-bottom">
                            <div class="d-flex justify-content-between mb-1">
                                <span style="font-size:13px;font-weight:500;"><?= htmlspecialchars($cat['category'] ?? 'Uncategorized') ?></span>
                                <span style="font-size:13px;color:#666;"><?= $cat['cnt'] ?></span>
                            </div>
                            <div class="progress" style="height:5px;">
                                <div class="progress-bar" style="width:<?= $pct ?>%;background:#0ea5e9;"></div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>

            <!-- By Department -->
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-building"></i> Items Issued by Department</div>
                    <div class="card-body p-0">
                        <?php if ($by_dept->num_rows > 0): ?>
                            <?php while ($dept = $by_dept->fetch_assoc()): ?>
                            <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                                <div style="font-size:13px;font-weight:500;"><?= htmlspecialchars($dept['department_name']) ?></div>
                                <span class="badge bg-primary"><?= $dept['cnt'] ?> items</span>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="p-4 text-center text-muted">No issued items.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Top Employees -->
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-user-tie"></i> Top Employees (Items Held)</div>
                    <div class="card-body p-0">
                        <?php if ($top_emp->num_rows > 0): ?>
                            <?php $rank=1; while ($emp = $top_emp->fetch_assoc()): ?>
                            <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                                <div style="width:24px;height:24px;border-radius:50%;background:#f0f4f8;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#666;flex-shrink:0;">
                                    <?= $rank++ ?>
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <div style="font-size:13px;font-weight:600;"><?= htmlspecialchars($emp['employee_name']) ?></div>
                                    <div style="font-size:11px;color:#888;"><?= htmlspecialchars($emp['emp_code'] ?? '') ?></div>
                                </div>
                                <span class="badge bg-info"><?= $emp['cnt'] ?> items</span>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="p-4 text-center text-muted">No data.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Returns -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header"><i class="fas fa-undo"></i> Recent Returns</div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead><tr><th>Return Date</th><th>Product</th><th>SNID</th><th>Returned By</th></tr></thead>
                            <tbody>
                                <?php if ($returns->num_rows > 0):
                                    while ($r = $returns->fetch_assoc()): ?>
                                <tr>
                                    <td><?= formatDate($r['return_date']) ?></td>
                                    <td style="font-weight:500;"><?= htmlspecialchars($r['product_name']) ?></td>
                                    <td><span class="snid-tag"><?= htmlspecialchars($r['snid']) ?></span></td>
                                    <td><?= htmlspecialchars($r['employee_name']) ?></td>
                                </tr>
                                <?php endwhile; else: ?>
                                <tr><td colspan="4" class="text-center text-muted py-4">No returns recorded.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.col-lg-2-4 { flex: 0 0 auto; width: 20%; }
@media(max-width:768px){ .col-lg-2-4{width:50%;} }
</style>

<?php include '../includes/footer.php'; ?>

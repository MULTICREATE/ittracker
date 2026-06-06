<?php
// ============================================================
// Dashboard
// File: dashboard.php
// ============================================================
require_once 'includes/config.php';
requireLogin();
$page_title = 'Dashboard';

// ---- Fetch stats ----
$total_products = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$available      = $conn->query("SELECT COUNT(*) as c FROM products WHERE status='Available'")->fetch_assoc()['c'];
$in_use         = $conn->query("SELECT COUNT(*) as c FROM products WHERE status='In Use'")->fetch_assoc()['c'];
$repair         = $conn->query("SELECT COUNT(*) as c FROM products WHERE status='Repair'")->fetch_assoc()['c'];
$total_emp      = $conn->query("SELECT COUNT(*) as c FROM employees WHERE status='Active'")->fetch_assoc()['c'];
$total_issued   = $conn->query("SELECT COUNT(*) as c FROM product_issue WHERE status='Issued'")->fetch_assoc()['c'];

// ---- Recent issues ----
$recent_issues = $conn->query("
    SELECT pi.*, p.product_name, p.snid, e.employee_name, d.department_name
    FROM product_issue pi
    JOIN products p ON pi.product_id = p.id
    JOIN employees e ON pi.employee_id = e.id
    LEFT JOIN departments d ON pi.department_id = d.id
    ORDER BY pi.created_at DESC
    LIMIT 8
");

// ---- Recent products ----
$recent_products = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 5");

include 'includes/header.php';
?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-left">
            <button class="btn btn-sm btn-outline-secondary d-md-none" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <div class="topbar-title">Dashboard</div>
                <div class="topbar-breadcrumb">Welcome back, <?= htmlspecialchars($_SESSION['admin_name']) ?></div>
            </div>
        </div>
        <div class="topbar-right">
            <form action="search.php" method="GET" class="d-flex gap-2">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Search SNID or Serial..." style="width:220px;">
                <button class="btn btn-sm btn-primary"><i class="fas fa-search"></i></button>
            </form>
            <div class="topbar-admin">
                <div class="avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 2)) ?></div>
                <?= htmlspecialchars($_SESSION['admin_name']) ?>
            </div>
        </div>
    </div>

    <div class="page-content">
        <!-- Stat Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-boxes"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?= $total_products ?></div>
                        <div class="stat-label">Total Items</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?= $available ?></div>
                        <div class="stat-label">Available</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon cyan"><i class="fas fa-laptop"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?= $in_use ?></div>
                        <div class="stat-label">In Use</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon yellow"><i class="fas fa-tools"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?= $repair ?></div>
                        <div class="stat-label">In Repair</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?= $total_emp ?></div>
                        <div class="stat-label">Employees</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="stat-card">
                    <div class="stat-icon red"><i class="fas fa-share-square"></i></div>
                    <div class="stat-info">
                        <div class="stat-number"><?= $total_issued ?></div>
                        <div class="stat-label">Active Issues</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header"><i class="fas fa-bolt"></i> Quick Actions</div>
                    <div class="card-body d-flex flex-wrap gap-2">
                        <a href="add_product.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Product</a>
                        <a href="issue_product.php" class="btn btn-info text-white"><i class="fas fa-share-square me-2"></i>Issue Product</a>
                        <a href="return_product.php" class="btn btn-success"><i class="fas fa-undo me-2"></i>Return Product</a>
                        <a href="search.php" class="btn btn-secondary"><i class="fas fa-search me-2"></i>Search SNID</a>
                        <a href="admin/reports.php" class="btn btn-outline-primary"><i class="fas fa-chart-bar me-2"></i>Reports</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Issues & Recent Products -->
        <div class="row g-3">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-history"></i> Recent Issues
                        <a href="admin/history.php" class="btn btn-sm btn-outline-secondary ms-auto">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>SNID</th>
                                    <th>Employee</th>
                                    <th>Department</th>
                                    <th>Issue Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recent_issues->num_rows > 0): ?>
                                    <?php while ($row = $recent_issues->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                                        <td><span class="snid-tag"><?= htmlspecialchars($row['snid']) ?></span></td>
                                        <td><?= htmlspecialchars($row['employee_name']) ?></td>
                                        <td><?= htmlspecialchars($row['department_name'] ?? 'N/A') ?></td>
                                        <td><?= formatDate($row['issue_date']) ?></td>
                                        <td><?= statusBadge($row['status']) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center text-muted py-4">No issues recorded yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-clock"></i> Recently Added Products
                        <a href="admin/products.php" class="btn btn-sm btn-outline-secondary ms-auto">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <?php while ($p = $recent_products->fetch_assoc()): ?>
                        <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                            <div class="stat-icon blue" style="width:36px;height:36px;border-radius:8px;font-size:14px;flex-shrink:0;">
                                <i class="fas fa-laptop"></i>
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    <?= htmlspecialchars($p['product_name']) ?>
                                </div>
                                <div style="font-size:11px;color:#666;">
                                    <span class="snid-tag" style="font-size:10px;"><?= htmlspecialchars($p['snid']) ?></span>
                                </div>
                            </div>
                            <?= statusBadge($p['status']) ?>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

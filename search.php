<?php
// ============================================================
// Search by SNID or Serial Number — Core Feature
// File: search.php
// ============================================================
require_once 'includes/config.php';
requireLogin();
$page_title = 'Search SNID';

$query = sanitize($_GET['q'] ?? '');
$product = null;
$current_issue = null;
$history = null;

if (!empty($query)) {
    // Search product by SNID or serial number
    $stmt = $conn->prepare("SELECT * FROM products WHERE snid = ? OR serial_number = ? OR snid LIKE ? OR serial_number LIKE ?");
    $like = "%$query%";
    $stmt->bind_param('ssss', $query, $query, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product) {
        // Get current active issue
        $pid = $product['id'];
        $stmt2 = $conn->prepare("
            SELECT pi.*, e.employee_name, e.employee_id as emp_code, e.designation, e.email,
                   d.department_name, f.floor_name
            FROM product_issue pi
            JOIN employees e ON pi.employee_id = e.id
            LEFT JOIN departments d ON pi.department_id = d.id
            LEFT JOIN floors f ON pi.floor_id = f.id
            WHERE pi.product_id = ? AND pi.status = 'Issued'
            ORDER BY pi.issue_date DESC LIMIT 1
        ");
        $stmt2->bind_param('i', $pid);
        $stmt2->execute();
        $current_issue = $stmt2->get_result()->fetch_assoc();

        // Get full history
        $stmt3 = $conn->prepare("
            SELECT pi.*, e.employee_name, d.department_name, f.floor_name
            FROM product_issue pi
            JOIN employees e ON pi.employee_id = e.id
            LEFT JOIN departments d ON pi.department_id = d.id
            LEFT JOIN floors f ON pi.floor_id = f.id
            WHERE pi.product_id = ?
            ORDER BY pi.issue_date DESC
        ");
        $stmt3->bind_param('i', $pid);
        $stmt3->execute();
        $history = $stmt3->get_result();
    }
}

include 'includes/header.php';
?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <div class="topbar-title">Search SNID / Serial Number</div>
        </div>
        <div class="topbar-right">
            <div class="topbar-admin">
                <div class="avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 2)) ?></div>
                <?= htmlspecialchars($_SESSION['admin_name']) ?>
            </div>
        </div>
    </div>

    <div class="page-content">
        <!-- Search Box -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="d-flex gap-3 align-items-end flex-wrap">
                    <div style="flex:1;min-width:280px;">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-search me-1 text-primary"></i>
                            Search by SNID or Serial Number
                        </label>
                        <input type="text" name="q" class="form-control form-control-lg"
                               placeholder="Enter SNID (e.g. SNID-001) or Serial Number..."
                               value="<?= htmlspecialchars($query) ?>" autofocus>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                        <?php if (!empty($query)): ?>
                            <a href="search.php" class="btn btn-outline-secondary btn-lg ms-2">Clear</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($query) && !$product): ?>
            <!-- Not Found -->
            <div class="card">
                <div class="card-body">
                    <div class="empty-state">
                        <i class="fas fa-search-minus"></i>
                        <h4>No product found</h4>
                        <p class="text-muted">No item matched "<strong><?= htmlspecialchars($query) ?></strong>"</p>
                        <p class="text-muted small">Try searching with the exact SNID or serial number.</p>
                    </div>
                </div>
            </div>

        <?php elseif ($product): ?>
            <!-- Result Card -->
            <div class="search-result-card mb-4">
                <div class="search-result-header">
                    <div class="search-result-icon">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <div>
                        <div class="search-result-name"><?= htmlspecialchars($product['product_name']) ?></div>
                        <div class="search-result-snid">
                            SNID: <?= htmlspecialchars($product['snid']) ?>
                            &nbsp;|&nbsp;
                            Serial: <?= htmlspecialchars($product['serial_number']) ?>
                        </div>
                        <div class="mt-2"><?= statusBadge($product['status']) ?></div>
                    </div>
                    <div class="ms-auto d-flex gap-2">
                        <a href="add_product.php?edit=<?= $product['id'] ?>" class="btn btn-sm btn-outline-info text-info">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button onclick="window.print()" class="btn btn-sm btn-outline-light">
                            <i class="fas fa-print"></i> Print
                        </button>
                    </div>
                </div>

                <div class="search-result-body">
                    <!-- Product Info -->
                    <h6 class="fw-bold mb-3" style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#888;">
                        Product Information
                    </h6>
                    <div class="info-grid mb-4">
                        <div class="info-item">
                            <div class="info-label">Product Name</div>
                            <div class="info-value"><?= htmlspecialchars($product['product_name']) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Category</div>
                            <div class="info-value"><?= htmlspecialchars($product['category'] ?? 'N/A') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">SNID</div>
                            <div class="info-value mono"><?= htmlspecialchars($product['snid']) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Serial Number</div>
                            <div class="info-value mono"><?= htmlspecialchars($product['serial_number']) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Current Status</div>
                            <div class="info-value"><?= statusBadge($product['status']) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Purchase Date</div>
                            <div class="info-value"><?= formatDate($product['purchase_date']) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Vendor</div>
                            <div class="info-value"><?= htmlspecialchars($product['vendor'] ?? 'N/A') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Description</div>
                            <div class="info-value"><?= htmlspecialchars($product['description'] ?? 'N/A') ?></div>
                        </div>
                    </div>

                    <?php if ($current_issue): ?>
                    <!-- Current Assignment -->
                    <hr>
                    <h6 class="fw-bold mb-3" style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#888;">
                        Current Assignment
                    </h6>
                    <div class="info-grid mb-3">
                        <div class="info-item">
                            <div class="info-label">Assigned To</div>
                            <div class="info-value">
                                <i class="fas fa-user me-1 text-primary"></i>
                                <?= htmlspecialchars($current_issue['employee_name']) ?>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Employee ID</div>
                            <div class="info-value mono"><?= htmlspecialchars($current_issue['emp_code'] ?? 'N/A') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Designation</div>
                            <div class="info-value"><?= htmlspecialchars($current_issue['designation'] ?? 'N/A') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Department</div>
                            <div class="info-value">
                                <i class="fas fa-building me-1 text-info"></i>
                                <?= htmlspecialchars($current_issue['department_name'] ?? 'N/A') ?>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Floor</div>
                            <div class="info-value">
                                <i class="fas fa-layer-group me-1 text-success"></i>
                                <?= htmlspecialchars($current_issue['floor_name'] ?? 'N/A') ?>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Location</div>
                            <div class="info-value">
                                <i class="fas fa-map-marker-alt me-1 text-danger"></i>
                                <?= htmlspecialchars($current_issue['location'] ?? 'N/A') ?>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Approved By</div>
                            <div class="info-value">
                                <i class="fas fa-user-check me-1 text-warning"></i>
                                <?= htmlspecialchars($current_issue['approved_by'] ?? 'N/A') ?>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Date of Issue</div>
                            <div class="info-value"><?= formatDate($current_issue['issue_date']) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Purpose</div>
                            <div class="info-value"><?= htmlspecialchars($current_issue['purpose'] ?? 'N/A') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Remarks</div>
                            <div class="info-value"><?= htmlspecialchars($current_issue['remarks'] ?? 'N/A') ?></div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        This item is currently <strong>not assigned</strong> to anyone.
                        <a href="issue_product.php?product_id=<?= $product['id'] ?>" class="btn btn-sm btn-success ms-3">Issue Now</a>
                    </div>
                    <?php endif; ?>

                    <!-- Movement History -->
                    <?php if ($history && $history->num_rows > 0): ?>
                    <hr>
                    <h6 class="fw-bold mb-3" style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#888;">
                        Movement History (<?= $history->num_rows ?> records)
                    </h6>
                    <div class="timeline">
                        <?php while ($h = $history->fetch_assoc()): ?>
                        <div class="timeline-item">
                            <div class="timeline-dot">
                                <?php if ($h['status'] === 'Issued'): ?>
                                    <i class="fas fa-arrow-right"></i>
                                <?php elseif ($h['status'] === 'Returned'): ?>
                                    <i class="fas fa-arrow-left"></i>
                                <?php else: ?>
                                    <i class="fas fa-circle"></i>
                                <?php endif; ?>
                            </div>
                            <div class="timeline-content">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div>
                                        <div class="timeline-action">
                                            <?= $h['status'] === 'Issued' ? 'Issued to' : 'Returned by' ?>
                                            <strong><?= htmlspecialchars($h['employee_name']) ?></strong>
                                        </div>
                                        <div class="timeline-detail">
                                            <?= htmlspecialchars($h['department_name'] ?? '') ?>
                                            <?php if ($h['floor_name']): ?> · <?= htmlspecialchars($h['floor_name']) ?><?php endif; ?>
                                            <?php if ($h['location']): ?> · <?= htmlspecialchars($h['location']) ?><?php endif; ?>
                                        </div>
                                        <?php if ($h['approved_by']): ?>
                                        <div class="timeline-detail">Approved by: <?= htmlspecialchars($h['approved_by']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-end">
                                        <div class="timeline-date">
                                            Issued: <?= formatDate($h['issue_date']) ?>
                                            <?php if ($h['return_date']): ?><br>Returned: <?= formatDate($h['return_date']) ?><?php endif; ?>
                                        </div>
                                        <?= statusBadge($h['status']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        <?php elseif (empty($query)): ?>
            <!-- Default State -->
            <div class="card">
                <div class="card-body">
                    <div class="empty-state">
                        <i class="fas fa-barcode"></i>
                        <h4>Enter SNID or Serial Number</h4>
                        <p class="text-muted">Search for any IT asset to see its full tracking details, current user, location, and movement history.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

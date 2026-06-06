<?php
// ============================================================
// All Products List
// File: admin/products.php
// ============================================================
require_once '../includes/config.php';
requireLogin();
$page_title = 'All Products';

$success = $error = '';

// Handle delete
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM products WHERE id=$del_id")) {
        $success = 'Product deleted.';
    } else {
        $error = 'Cannot delete — product may have issue records.';
    }
}

// Filter
$filter_status = sanitize($_GET['status'] ?? '');
$filter_cat    = sanitize($_GET['category'] ?? '');
$search        = sanitize($_GET['s'] ?? '');

$where = 'WHERE 1=1';
if ($filter_status) $where .= " AND p.status='$filter_status'";
if ($filter_cat)    $where .= " AND p.category='$filter_cat'";
if ($search)        $where .= " AND (p.product_name LIKE '%$search%' OR p.snid LIKE '%$search%' OR p.serial_number LIKE '%$search%')";

$products = $conn->query("SELECT * FROM products $where ORDER BY created_at DESC");

include '../includes/header.php';
?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <div class="topbar-title">All Products</div>
        </div>
        <div class="topbar-right">
            <a href="../add_product.php" class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-1"></i>Add Product
            </a>
            <div class="topbar-admin">
                <div class="avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 2)) ?></div>
                <?= htmlspecialchars($_SESSION['admin_name']) ?>
            </div>
        </div>
    </div>

    <div class="page-content">
        <?php if ($success): ?><div class="alert alert-success alert-auto-dismiss"><?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger alert-auto-dismiss"><?= $error ?></div><?php endif; ?>

        <!-- Filters -->
        <div class="card mb-3">
            <div class="card-body py-2">
                <form class="d-flex flex-wrap gap-2 align-items-end" method="GET">
                    <div>
                        <label class="form-label mb-1" style="font-size:11px;">Search</label>
                        <input type="text" name="s" class="form-control form-control-sm" placeholder="Name / SNID / Serial" value="<?= htmlspecialchars($search) ?>" style="width:200px;">
                    </div>
                    <div>
                        <label class="form-label mb-1" style="font-size:11px;">Status</label>
                        <select name="status" class="form-select form-select-sm" style="width:130px;">
                            <option value="">All Status</option>
                            <?php foreach (['Available','In Use','Repair','Retired'] as $s): ?>
                                <option <?= $filter_status==$s?'selected':'' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                        <a href="products.php" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
                    </div>
                    <div class="ms-auto">
                        <input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Live filter table..." style="width:200px;">
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-boxes"></i>
                Products (<?= $products->num_rows ?>)
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th data-sort>Product Name</th>
                            <th data-sort>Category</th>
                            <th data-sort>SNID</th>
                            <th>Serial Number</th>
                            <th data-sort>Status</th>
                            <th>Purchase Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($products->num_rows > 0): ?>
                            <?php $i = 1; while ($p = $products->fetch_assoc()): ?>
                            <tr>
                                <td style="color:#999;"><?= $i++ ?></td>
                                <td>
                                    <div style="font-weight:600;"><?= htmlspecialchars($p['product_name']) ?></div>
                                    <?php if ($p['description']): ?>
                                    <div style="font-size:11px;color:#888;"><?= htmlspecialchars(substr($p['description'], 0, 50)) ?>...</div>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($p['category'] ?? '—') ?></td>
                                <td><span class="snid-tag"><?= htmlspecialchars($p['snid']) ?></span></td>
                                <td style="font-family:monospace;font-size:12px;"><?= htmlspecialchars($p['serial_number'] ?? '—') ?></td>
                                <td><?= statusBadge($p['status']) ?></td>
                                <td><?= formatDate($p['purchase_date']) ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="../search.php?q=<?= urlencode($p['snid']) ?>" class="btn btn-sm btn-outline-secondary btn-action" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="../add_product.php?edit=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary btn-action" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="../issue_product.php?product_id=<?= $p['id'] ?>"
                                           class="btn btn-sm btn-outline-info btn-action" title="Issue"
                                           <?= $p['status']!='Available'?'style="opacity:0.4;pointer-events:none;"':'' ?>>
                                            <i class="fas fa-share-square"></i>
                                        </a>
                                        <a href="products.php?delete=<?= $p['id'] ?>"
                                           class="btn btn-sm btn-outline-danger btn-action"
                                           data-confirm="Delete '<?= htmlspecialchars($p['product_name']) ?>'? This cannot be undone."
                                           title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="fas fa-box-open"></i>
                                        <h4>No products found</h4>
                                        <a href="../add_product.php" class="btn btn-primary mt-2">Add First Product</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

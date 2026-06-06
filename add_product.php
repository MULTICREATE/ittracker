<?php
// ============================================================
// Add / Edit Product
// File: add_product.php
// ============================================================
require_once 'includes/config.php';
requireLogin();
$page_title = 'Add Product';

$success = $error = '';
$product = ['id'=>'','product_name'=>'','category'=>'','snid'=>'','serial_number'=>'','description'=>'','status'=>'Available','purchase_date'=>'','purchase_price'=>'','vendor'=>'','remarks'=>''];
$edit_mode = false;

// Load for editing
$edit_id = intval($_GET['edit'] ?? 0);
if ($edit_id > 0) {
    $res = $conn->query("SELECT * FROM products WHERE id=$edit_id");
    if ($res->num_rows) {
        $product = $res->fetch_assoc();
        $edit_mode = true;
        $page_title = 'Edit Product';
    }
}

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = intval($_POST['id'] ?? 0);
    $product_name = sanitize($_POST['product_name']);
    $category     = sanitize($_POST['category']);
    $snid         = sanitize($_POST['snid']);
    $serial       = sanitize($_POST['serial_number']);
    $description  = sanitize($_POST['description']);
    $status       = sanitize($_POST['status']);
    $purchase_date= sanitize($_POST['purchase_date']);
    $price        = floatval($_POST['purchase_price'] ?? 0);
    $vendor       = sanitize($_POST['vendor']);
    $remarks      = sanitize($_POST['remarks']);

    if (empty($product_name) || empty($snid)) {
        $error = 'Product name and SNID are required.';
    } else {
        if ($id > 0) {
            // UPDATE
            $stmt = $conn->prepare("UPDATE products SET product_name=?,category=?,snid=?,serial_number=?,description=?,status=?,purchase_date=?,purchase_price=?,vendor=?,remarks=? WHERE id=?");
            $stmt->bind_param('sssssssdssi', $product_name,$category,$snid,$serial,$description,$status,$purchase_date,$price,$vendor,$remarks,$id);
            if ($stmt->execute()) {
                // Log history
                $conn->query("INSERT INTO product_history (product_id,action,action_detail,performed_by) VALUES ($id,'Updated','Product details updated','{$_SESSION['admin_name']}')");
                $success = 'Product updated successfully!';
                $edit_mode = true;
            } else {
                $error = 'Update failed: ' . $conn->error;
            }
        } else {
            // INSERT
            $stmt = $conn->prepare("INSERT INTO products (product_name,category,snid,serial_number,description,status,purchase_date,purchase_price,vendor,remarks) VALUES (?,?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param('sssssssdss', $product_name,$category,$snid,$serial,$description,$status,$purchase_date,$price,$vendor,$remarks);
            if ($stmt->execute()) {
                $new_id = $conn->insert_id;
                $conn->query("INSERT INTO product_history (product_id,action,action_detail,performed_by) VALUES ($new_id,'Added','New product added','{$_SESSION['admin_name']}')");
                $success = 'Product added successfully! <a href="admin/products.php">View All Products</a>';
                $product = ['id'=>'','product_name'=>'','category'=>'','snid'=>'','serial_number'=>'','description'=>'','status'=>'Available','purchase_date'=>'','purchase_price'=>'','vendor'=>'','remarks'=>''];
            } else {
                $error = 'Error: ' . $conn->error . ' (SNID or Serial may already exist)';
            }
        }
    }
}

$categories = ['Laptop','Desktop','Monitor','Printer','Scanner','Phone','Tablet','Keyboard','Mouse','UPS','Switch/Router','Server','Projector','Camera','Headset','Other'];
$statuses   = ['Available','In Use','Repair','Retired'];

include 'includes/header.php';
?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <div class="topbar-title"><?= $edit_mode ? 'Edit Product' : 'Add New Product' ?></div>
            <a href="admin/products.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>All Products
            </a>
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
            <div class="alert alert-success alert-auto-dismiss"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-auto-dismiss"><?= $error ?></div>
        <?php endif; ?>

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-<?= $edit_mode ? 'edit' : 'plus-circle' ?>"></i>
                        <?= $edit_mode ? 'Edit Product Details' : 'Add New IT Asset' ?>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $product['id'] ?>">

                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" name="product_name" class="form-control"
                                           value="<?= htmlspecialchars($product['product_name']) ?>" required
                                           placeholder="e.g. Dell Laptop XPS 15">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Category</label>
                                    <select name="category" class="form-select">
                                        <option value="">-- Select --</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option <?= $product['category']==$cat?'selected':'' ?>><?= $cat ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">SNID (Asset ID) <span class="text-danger">*</span></label>
                                    <input type="text" name="snid" class="form-control"
                                           value="<?= htmlspecialchars($product['snid']) ?>" required
                                           placeholder="e.g. SNID-001">
                                    <div class="form-text">Unique internal asset identifier</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Serial Number</label>
                                    <input type="text" name="serial_number" class="form-control"
                                           value="<?= htmlspecialchars($product['serial_number']) ?>"
                                           placeholder="Manufacturer serial number">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="2"
                                              placeholder="Specs, configuration details..."><?= htmlspecialchars($product['description']) ?></textarea>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <?php foreach ($statuses as $s): ?>
                                            <option <?= $product['status']==$s?'selected':'' ?>><?= $s ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Purchase Date</label>
                                    <input type="date" name="purchase_date" class="form-control"
                                           value="<?= htmlspecialchars($product['purchase_date']) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Purchase Price ($)</label>
                                    <input type="number" name="purchase_price" class="form-control" step="0.01"
                                           value="<?= htmlspecialchars($product['purchase_price']) ?>"
                                           placeholder="0.00">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Vendor / Supplier</label>
                                    <input type="text" name="vendor" class="form-control"
                                           value="<?= htmlspecialchars($product['vendor']) ?>"
                                           placeholder="e.g. Dell Technologies">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Remarks</label>
                                    <input type="text" name="remarks" class="form-control"
                                           value="<?= htmlspecialchars($product['remarks']) ?>"
                                           placeholder="Any notes...">
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="fas fa-save me-2"></i>
                                        <?= $edit_mode ? 'Update Product' : 'Add Product' ?>
                                    </button>
                                    <?php if ($edit_mode): ?>
                                        <a href="add_product.php" class="btn btn-outline-secondary ms-2">
                                            <i class="fas fa-plus me-1"></i>Add New
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-info-circle"></i> Instructions</div>
                    <div class="card-body">
                        <ul style="font-size:13px;padding-left:18px;color:#555;line-height:2;">
                            <li><strong>SNID</strong> — your unique internal asset ID (e.g. SNID-001)</li>
                            <li><strong>Serial Number</strong> — manufacturer's serial</li>
                            <li>SNID and Serial must be unique</li>
                            <li>Set status to <strong>Available</strong> for new items</li>
                            <li>Use <strong>Issue Product</strong> to assign to an employee</li>
                        </ul>
                    </div>
                </div>
                <?php if ($edit_mode && $product['id']): ?>
                <div class="card mt-3">
                    <div class="card-header"><i class="fas fa-cog"></i> Actions</div>
                    <div class="card-body d-flex flex-column gap-2">
                        <a href="issue_product.php?product_id=<?= $product['id'] ?>" class="btn btn-info text-white">
                            <i class="fas fa-share-square me-2"></i>Issue This Product
                        </a>
                        <a href="search.php?q=<?= urlencode($product['snid']) ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-search me-2"></i>View Full Details
                        </a>
                        <a href="admin/products.php?delete=<?= $product['id'] ?>"
                           class="btn btn-outline-danger"
                           data-confirm="Delete this product? This cannot be undone.">
                            <i class="fas fa-trash me-2"></i>Delete Product
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

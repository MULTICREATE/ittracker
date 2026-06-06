<?php
// ============================================================
// Floor Management
// File: admin/floors.php
// ============================================================
require_once '../includes/config.php';
requireLogin();
$page_title = 'Floors';

$success = $error = '';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM floors WHERE id=$id")) $success = 'Floor deleted.';
    else $error = 'Cannot delete floor.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = intval($_POST['id'] ?? 0);
    $name = sanitize($_POST['floor_name']);
    if (empty($name)) { $error = 'Floor name required.'; }
    elseif ($id > 0) {
        $stmt = $conn->prepare("UPDATE floors SET floor_name=? WHERE id=?");
        $stmt->bind_param('si', $name, $id);
        if ($stmt->execute()) $success = 'Updated.';
        else $error = $conn->error;
    } else {
        $stmt = $conn->prepare("INSERT INTO floors (floor_name) VALUES (?)");
        $stmt->bind_param('s', $name);
        if ($stmt->execute()) $success = 'Floor added.';
        else $error = $conn->error;
    }
}

$floors = $conn->query("SELECT * FROM floors ORDER BY id");
$edit   = ['id'=>'','floor_name'=>''];
if (isset($_GET['edit'])) {
    $res = $conn->query("SELECT * FROM floors WHERE id=".intval($_GET['edit']));
    if ($res->num_rows) $edit = $res->fetch_assoc();
}

include '../includes/header.php';
?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left"><div class="topbar-title">Floor Management</div></div>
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
                    <div class="card-header"><i class="fas fa-layer-group"></i> <?= $edit['id'] ? 'Edit' : 'Add' ?> Floor</div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $edit['id'] ?>">
                            <div class="mb-3">
                                <label class="form-label">Floor Name <span class="text-danger">*</span></label>
                                <input type="text" name="floor_name" class="form-control"
                                       value="<?= htmlspecialchars($edit['floor_name']) ?>"
                                       placeholder="e.g. Ground Floor, 2nd Floor" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-1"></i><?= $edit['id'] ? 'Update' : 'Add Floor' ?>
                            </button>
                            <?php if ($edit['id']): ?>
                                <a href="floors.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header"><i class="fas fa-list"></i> All Floors</div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead><tr><th>#</th><th>Floor Name</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php $i=1; while ($f = $floors->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td style="font-weight:500;"><?= htmlspecialchars($f['floor_name']) ?></td>
                                    <td>
                                        <a href="floors.php?edit=<?= $f['id'] ?>" class="btn btn-sm btn-outline-primary btn-action"><i class="fas fa-edit"></i></a>
                                        <a href="floors.php?delete=<?= $f['id'] ?>"
                                           class="btn btn-sm btn-outline-danger btn-action ms-1"
                                           data-confirm="Delete '<?= htmlspecialchars($f['floor_name']) ?>'?">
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

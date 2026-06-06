<?php
// ============================================================
// Change Password
// File: admin/change_password.php
// ============================================================
require_once '../includes/config.php';
requireLogin();
$page_title = 'Change Password';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current  = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm  = $_POST['confirm_password'];

    $admin_id = $_SESSION['admin_id'];
    $res = $conn->query("SELECT password FROM admin_users WHERE id=$admin_id")->fetch_assoc();

    if (!password_verify($current, $res['password'])) {
        $error = 'Current password is incorrect.';
    } elseif (strlen($new_pass) < 6) {
        $error = 'New password must be at least 6 characters.';
    } elseif ($new_pass !== $confirm) {
        $error = 'New passwords do not match.';
    } else {
        $hash = password_hash($new_pass, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE admin_users SET password=? WHERE id=?");
        $stmt->bind_param('si', $hash, $admin_id);
        if ($stmt->execute()) $success = 'Password changed successfully!';
        else $error = 'Failed to update password.';
    }
}

include '../includes/header.php';
?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left"><div class="topbar-title">Change Password</div></div>
        <div class="topbar-right">
            <div class="topbar-admin">
                <div class="avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 2)) ?></div>
                <?= htmlspecialchars($_SESSION['admin_name']) ?>
            </div>
        </div>
    </div>

    <div class="page-content">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <?php if ($success): ?><div class="alert alert-success alert-auto-dismiss"><?= $success ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

                <div class="card">
                    <div class="card-header"><i class="fas fa-key"></i> Change Your Password</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-control" required minlength="6">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-2"></i>Update Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<?php
// ============================================================
// Admin Login Page
// File: login.php
// ============================================================
require_once 'includes/config.php';

// Redirect if already logged in
if (isLoggedIn()) redirect('dashboard.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, username, password, full_name FROM admin_users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id']   = $admin['id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['username']   = $admin['username'];
                redirect('dashboard.php');
            } else {
                $error = 'Invalid password. Please try again.';
            }
        } else {
            $error = 'Username not found.';
        }
    } else {
        $error = 'Please enter username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — IT Tracker</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-page">
    <div class="login-bg-grid"></div>

    <div class="login-card">
        <div class="login-logo">
            <div class="login-logo-icon">
                <i class="fas fa-laptop-code"></i>
            </div>
            <div class="login-title">IT Tracker</div>
            <div class="login-subtitle">IT ACCESSORIES TRACKING MANAGEMENT SYSTEM</div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 mb-3" style="font-size:13px;">
                <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-4">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:#0f1923;border-color:#1e2d3d;color:#3d5568;">
                        <i class="fas fa-user"></i>
                    </span>
                    <input type="text" name="username" class="form-control" placeholder="Enter username"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:#0f1923;border-color:#1e2d3d;color:#3d5568;">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>Sign In
            </button>
        </form>

        <p style="color:#3d5568;font-size:11px;text-align:center;margin-top:20px;">
            First time? Run <code style="color:#38bdf8;">setup.php</code> to create admin account
        </p>
    </div>
</div>
</body>
</html>

<?php
// ============================================================
// Database Configuration
// File: includes/config.php
// Edit DB_HOST, DB_USER, DB_PASS, DB_NAME as per your setup
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // XAMPP default username
define('DB_PASS', '');            // XAMPP default password (empty)
define('DB_NAME', 'it_tracker');

define('SITE_NAME', 'IT Tracker');
define('SITE_FULL_NAME', 'IT Accessories Tracking Management System');
define('ADMIN_EMAIL', 'admin@company.com');

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("
    <div style='font-family:Arial;padding:40px;text-align:center;'>
        <h2 style='color:red;'>⚠️ Database Connection Failed</h2>
        <p>" . $conn->connect_error . "</p>
        <p>Please check your database settings in <strong>includes/config.php</strong></p>
        <p>Make sure you have imported <strong>database.sql</strong> in phpMyAdmin</p>
    </div>");
}

// Set charset
$conn->set_charset("utf8mb4");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function: Redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper function: Check if admin is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Helper function: Require login (call at top of protected pages)
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('../login.php');
    }
}

// Helper function: Sanitize input
function sanitize($data) {
    global $conn;
    return htmlspecialchars(strip_tags(trim($conn->real_escape_string($data))));
}

// Helper function: Format date
function formatDate($date) {
    if (empty($date) || $date == '0000-00-00') return 'N/A';
    return date('d M Y', strtotime($date));
}

// Helper function: Status badge HTML
function statusBadge($status) {
    $badges = [
        'Available' => 'success',
        'In Use'    => 'primary',
        'Repair'    => 'warning',
        'Retired'   => 'secondary',
        'Issued'    => 'primary',
        'Returned'  => 'success',
        'Overdue'   => 'danger',
        'Active'    => 'success',
        'Inactive'  => 'danger',
    ];
    $color = $badges[$status] ?? 'secondary';
    return "<span class='badge bg-{$color}'>{$status}</span>";
}
?>

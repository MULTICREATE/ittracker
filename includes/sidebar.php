<?php
// ============================================================
// Sidebar Navigation Include
// File: includes/sidebar.php
// ============================================================
?>
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="fas fa-laptop-code"></i>
        </div>
        <div class="brand-text">
            <span class="brand-title">IT Tracker</span>
            <span class="brand-sub">Asset Management</span>
        </div>
    </div>

    <div class="sidebar-search">
        <form action="/search.php" method="GET">
            <div class="input-group">
                <input type="text" class="form-control" name="q" placeholder="Quick Search SNID...">
                <button class="btn btn-search" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="/ittracker/dashboard.php" class="nav-item <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="/ittracker/search.php" class="nav-item <?= basename($_SERVER['PHP_SELF'])=='search.php'?'active':'' ?>">
            <i class="fas fa-search"></i>
            <span>Search SNID</span>
        </a>

        <div class="nav-section-label">Products</div>
        <a href="/ittracker/add_product.php" class="nav-item <?= basename($_SERVER['PHP_SELF'])=='add_product.php'?'active':'' ?>">
            <i class="fas fa-plus-circle"></i>
            <span>Add Product</span>
        </a>
        <a href="/ittracker/admin/products.php" class="nav-item <?= basename($_SERVER['PHP_SELF'])=='products.php'?'active':'' ?>">
            <i class="fas fa-boxes"></i>
            <span>All Products</span>
        </a>
        <a href="/ittracker/issue_product.php" class="nav-item <?= basename($_SERVER['PHP_SELF'])=='issue_product.php'?'active':'' ?>">
            <i class="fas fa-share-square"></i>
            <span>Issue Product</span>
        </a>
        <a href="/ittracker/return_product.php" class="nav-item <?= basename($_SERVER['PHP_SELF'])=='return_product.php'?'active':'' ?>">
            <i class="fas fa-undo-alt"></i>
            <span>Return Product</span>
        </a>

        <div class="nav-section-label">Management</div>
        <a href="/ittracker/admin/employees.php" class="nav-item <?= basename($_SERVER['PHP_SELF'])=='employees.php'?'active':'' ?>">
            <i class="fas fa-users"></i>
            <span>Employees</span>
        </a>
        <a href="/ittracker/admin/departments.php" class="nav-item <?= basename($_SERVER['PHP_SELF'])=='departments.php'?'active':'' ?>">
            <i class="fas fa-building"></i>
            <span>Departments</span>
        </a>
        <a href="/ittracker/admin/floors.php" class="nav-item <?= basename($_SERVER['PHP_SELF'])=='floors.php'?'active':'' ?>">
            <i class="fas fa-layer-group"></i>
            <span>Floors</span>
        </a>

        <div class="nav-section-label">Reports</div>
        <a href="/ittracker/admin/history.php" class="nav-item <?= basename($_SERVER['PHP_SELF'])=='history.php'?'active':'' ?>">
            <i class="fas fa-history"></i>
            <span>Product History</span>
        </a>
        <a href="/ittracker/admin/reports.php" class="nav-item <?= basename($_SERVER['PHP_SELF'])=='reports.php'?'active':'' ?>">
            <i class="fas fa-chart-bar"></i>
            <span>Reports</span>
        </a>

        <div class="nav-section-label">Account</div>
        <a href="/ittracker/admin/change_password.php" class="nav-item">
            <i class="fas fa-key"></i>
            <span>Change Password</span>
        </a>
        <a href="/ittracker/logout.php" class="nav-item text-danger-nav">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </nav>
</div>
<!-- /Sidebar -->

<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
checkAuth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " - " . SITE_NAME : SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 250px; }
        body { background-color: #f4f7f6; }
        #sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; left: 0; top: 0; background: #2c3e50; color: white; transition: all 0.3s; z-index: 1000; }
        #content { margin-left: var(--sidebar-width); transition: all 0.3s; padding: 20px; }
        .nav-link { color: rgba(255,255,255,0.8); padding: 10px 20px; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(255,255,255,0.1); }
        @media (max-width: 768px) {
            #sidebar { left: -250px; }
            #sidebar.active { left: 0; }
            #content { margin-left: 0; }
            #content.active { margin-left: var(--sidebar-width); }
        }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
    </style>
</head>
<body>
    <div id="sidebar">
        <div class="p-3">
            <h4><?php echo SITE_NAME; ?></h4>
            <hr>
            <p class="small text-uppercase mb-1">Main</p>
            <nav class="nav flex-column">
                <a class="nav-link" href="<?php echo SITE_URL; ?>/index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/modules/pos/index.php"><i class="bi bi-cart me-2"></i> POS (Sale)</a>
            </nav>

            <p class="small text-uppercase mt-3 mb-1">Inventory</p>
            <nav class="nav flex-column">
                <a class="nav-link" href="<?php echo SITE_URL; ?>/modules/inventory/index.php"><i class="bi bi-capsule me-2"></i> Medicines</a>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/modules/categories/index.php"><i class="bi bi-tags me-2"></i> Categories</a>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/modules/suppliers/index.php"><i class="bi bi-truck me-2"></i> Suppliers</a>
            </nav>

            <p class="small text-uppercase mt-3 mb-1">People</p>
            <nav class="nav flex-column">
                <a class="nav-link" href="<?php echo SITE_URL; ?>/modules/customers/index.php"><i class="bi bi-people me-2"></i> Customers</a>
                <?php if (hasRole('Admin')): ?>
                <a class="nav-link" href="<?php echo SITE_URL; ?>/modules/users/index.php"><i class="bi bi-person-badge me-2"></i> Users (HRM)</a>
                <?php endif; ?>
            </nav>

            <p class="small text-uppercase mt-3 mb-1">Reports</p>
            <nav class="nav flex-column">
                <a class="nav-link" href="<?php echo SITE_URL; ?>/modules/reports/sales.php"><i class="bi bi-graph-up me-2"></i> Sales Reports</a>
            </nav>

            <div class="mt-auto p-3">
                <hr>
                <a class="nav-link text-danger" href="<?php echo SITE_URL; ?>/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </div>
        </div>
    </div>

    <div id="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white mb-4 rounded shadow-sm">
            <div class="container-fluid">
                <button type="button" id="sidebarCollapse" class="btn btn-outline-secondary d-md-none">
                    <i class="bi bi-list"></i>
                </button>
                <div class="ms-auto d-flex align-items-center">
                    <span class="me-3 d-none d-md-inline">Welcome, <strong><?php echo $_SESSION['full_name']; ?></strong> (<?php echo $_SESSION['role_name']; ?>)</span>
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" id="userMenu" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/logout.php">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <div class="container-fluid">
            <?php displayFlash(); ?>

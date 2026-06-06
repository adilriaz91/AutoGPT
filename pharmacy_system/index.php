<?php
$pageTitle = "Dashboard";
require_once 'includes/header.php';

// Stats
$total_medicines = $pdo->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
$low_stock = $pdo->query("SELECT COUNT(*) FROM medicines WHERE stock_quantity <= min_stock_level")->fetchColumn();
$today_sales = $pdo->query("SELECT SUM(payable_amount) FROM sales WHERE DATE(sale_date) = CURDATE()")->fetchColumn() ?: 0;
$total_customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();

// Recent Sales
$recent_sales = $pdo->query("SELECT s.*, c.name as customer_name FROM sales s LEFT JOIN customers c ON s.customer_id = c.id ORDER BY s.sale_date DESC LIMIT 5")->fetchAll();
?>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Today's Sales</h6>
                        <h2 class="mb-0">$<?php echo number_format($today_sales, 2); ?></h2>
                    </div>
                    <i class="bi bi-currency-dollar fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between small">
                <a class="text-white stretched-link" href="modules/reports/sales.php">View Report</a>
                <i class="bi bi-chevron-right"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Medicines</h6>
                        <h2 class="mb-0"><?php echo $total_medicines; ?></h2>
                    </div>
                    <i class="bi bi-capsule fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between small">
                <a class="text-white stretched-link" href="modules/inventory/index.php">View Inventory</a>
                <i class="bi bi-chevron-right"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-dark h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Low Stock</h6>
                        <h2 class="mb-0"><?php echo $low_stock; ?></h2>
                    </div>
                    <i class="bi bi-exclamation-triangle fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between small text-dark">
                <a class="text-dark stretched-link" href="modules/inventory/index.php">Check Items</a>
                <i class="bi bi-chevron-right"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Customers</h6>
                        <h2 class="mb-0"><?php echo $total_customers; ?></h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between small">
                <a class="text-white stretched-link" href="modules/customers/index.php">View All</a>
                <i class="bi bi-chevron-right"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history me-1"></i> Recent Sales
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_sales as $sale): ?>
                            <tr>
                                <td><?php echo date('M d, H:i', strtotime($sale['sale_date'])); ?></td>
                                <td><?php echo $sale['customer_name'] ?: 'Walk-in'; ?></td>
                                <td>$<?php echo number_format($sale['payable_amount'], 2); ?></td>
                                <td><span class="badge bg-success"><?php echo ucfirst($sale['payment_status']); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header text-danger">
                <i class="bi bi-bell me-1"></i> Critical Stock Alerts
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php
                    $alerts = $pdo->query("SELECT name, stock_quantity FROM medicines WHERE stock_quantity <= min_stock_level LIMIT 5")->fetchAll();
                    foreach ($alerts as $alert):
                    ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo $alert['name']; ?>
                        <span class="badge bg-danger rounded-pill"><?php echo $alert['stock_quantity']; ?></span>
                    </li>
                    <?php endforeach; ?>
                    <?php if (empty($alerts)): ?>
                        <li class="list-group-item">No alerts</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

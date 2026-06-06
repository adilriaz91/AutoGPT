<?php
$pageTitle = "Sales Reports";
require_once '../../includes/header.php';

$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');

$stmt = $pdo->prepare("SELECT s.*, c.name as customer_name, u.full_name as seller_name
                      FROM sales s
                      LEFT JOIN customers c ON s.customer_id = c.id
                      LEFT JOIN users u ON s.user_id = u.id
                      WHERE DATE(s.sale_date) BETWEEN ? AND ?
                      ORDER BY s.sale_date DESC");
$stmt->execute([$startDate, $endDate]);
$sales = $stmt->fetchAll();

$total_revenue = 0;
foreach ($sales as $sale) { $total_revenue += $sale['payable_amount']; }
?>

<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3" method="GET">
            <div class="col-md-4">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?php echo $startDate; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?php echo $endDate; ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter Report</button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-primary">
            <div class="card-body text-center">
                <h6 class="text-muted">Total Revenue</h6>
                <h3>$<?php echo number_format($total_revenue, 2); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card border-success">
            <div class="card-body text-center">
                <h6 class="text-muted">Transactions</h6>
                <h3><?php echo count($sales); ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Sales Details</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Invoice ID</th>
                        <th>Customer</th>
                        <th>Seller</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sales as $sale): ?>
                    <tr>
                        <td><?php echo $sale['sale_date']; ?></td>
                        <td>#<?php echo $sale['id']; ?></td>
                        <td><?php echo $sale['customer_name'] ?: 'Walk-in'; ?></td>
                        <td><?php echo $sale['seller_name']; ?></td>
                        <td>$<?php echo number_format($sale['payable_amount'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($sales)): ?>
                    <tr><td colspan="5" class="text-center py-4">No records found for this period.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

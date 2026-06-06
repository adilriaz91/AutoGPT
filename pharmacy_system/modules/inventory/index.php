<?php
$pageTitle = "Inventory Management";
require_once '../../includes/header.php';

// Fetch Medicines
$stmt = $pdo->query("SELECT m.*, c.name as category_name, s.name as supplier_name
                    FROM medicines m
                    LEFT JOIN categories c ON m.category_id = c.id
                    LEFT JOIN suppliers s ON m.supplier_id = s.id
                    ORDER BY m.name ASC");
$medicines = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Inventory Management</h2>
    <div>
        <a href="../categories/index.php" class="btn btn-outline-secondary me-2">Categories</a>
        <a href="../suppliers/index.php" class="btn btn-outline-secondary me-2">Suppliers</a>
        <a href="add.php" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Add Medicine</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Medicine Name</th>
                        <th>Category</th>
                        <th>Supplier</th>
                        <th>Price (Sale)</th>
                        <th>Stock</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($medicines as $med): ?>
                    <tr class="<?php echo $med['stock_quantity'] <= $med['min_stock_level'] ? 'table-warning' : ''; ?>">
                        <td>
                            <strong><?php echo e($med['name']); ?></strong><br>
                            <small class="text-muted"><?php echo e($med['generic_name']); ?></small>
                        </td>
                        <td><?php echo e($med['category_name']); ?></td>
                        <td><?php echo e($med['supplier_name']); ?></td>
                        <td><?php echo e(number_format($med['sale_price'], 2)); ?></td>
                        <td>
                            <?php echo e($med['stock_quantity']); ?> <?php echo e($med['unit']); ?>
                            <?php if ($med['stock_quantity'] <= $med['min_stock_level']): ?>
                                <span class="badge bg-danger">Low Stock</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($med['expiry_date']); ?></td>
                        <td>
                            <?php
                            $expiry = strtotime($med['expiry_date']);
                            $today = strtotime(date('Y-m-d'));
                            if ($expiry < $today) {
                                echo '<span class="badge bg-danger">Expired</span>';
                            } elseif ($expiry < strtotime('+3 months')) {
                                echo '<span class="badge bg-warning text-dark">Near Expiry</span>';
                            } else {
                                echo '<span class="badge bg-success">Good</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?php echo $med['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <a href="delete.php?id=<?php echo $med['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

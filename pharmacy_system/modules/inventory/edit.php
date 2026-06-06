<?php
$pageTitle = "Edit Medicine";
require_once '../../includes/header.php';

$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = ?");
$stmt->execute([$id]);
$med = $stmt->fetch();

if (!$med) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $name = sanitize($_POST['name']);
    $generic_name = sanitize($_POST['generic_name']);
    $category_id = $_POST['category_id'];
    $supplier_id = $_POST['supplier_id'];
    $purchase_price = $_POST['purchase_price'];
    $sale_price = $_POST['sale_price'];
    $stock_quantity = $_POST['stock_quantity'];
    $expiry_date = $_POST['expiry_date'];
    $unit = sanitize($_POST['unit']);
    $min_stock_level = $_POST['min_stock_level'];

    try {
        $stmt = $pdo->prepare("UPDATE medicines SET name = ?, generic_name = ?, category_id = ?, supplier_id = ?, purchase_price = ?, sale_price = ?, stock_quantity = ?, expiry_date = ?, unit = ?, min_stock_level = ? WHERE id = ?");
        $stmt->execute([$name, $generic_name, $category_id, $supplier_id, $purchase_price, $sale_price, $stock_quantity, $expiry_date, $unit, $min_stock_level, $id]);
        setFlash('success', 'Medicine updated successfully.');
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } catch (PDOException $e) {
        $error = "Error updating medicine: " . $e->getMessage();
    }
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$suppliers = $pdo->query("SELECT * FROM suppliers")->fetchAll();
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Edit Medicine</h5>
    </div>
    <div class="card-body">
        <form method="POST">
            <?php csrfInput(); ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Medicine Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo e($med['name']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Generic Name</label>
                    <input type="text" name="generic_name" class="form-control" value="<?php echo e($med['generic_name']); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $med['category_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo e($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-select">
                        <?php foreach ($suppliers as $sup): ?>
                        <option value="<?php echo $sup['id']; ?>" <?php echo $med['supplier_id'] == $sup['id'] ? 'selected' : ''; ?>><?php echo e($sup['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Unit</label>
                    <input type="text" name="unit" class="form-control" value="<?php echo e($med['unit']); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Purchase Price</label>
                    <input type="number" step="0.01" name="purchase_price" class="form-control" value="<?php echo e($med['purchase_price']); ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Sale Price</label>
                    <input type="number" step="0.01" name="sale_price" class="form-control" value="<?php echo e($med['sale_price']); ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Stock Quantity</label>
                    <input type="number" name="stock_quantity" class="form-control" value="<?php echo e($med['stock_quantity']); ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Min Stock Level</label>
                    <input type="number" name="min_stock_level" class="form-control" value="<?php echo e($med['min_stock_level']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Expiry Date</label>
                    <input type="date" name="expiry_date" class="form-control" value="<?php echo e($med['expiry_date']); ?>" required>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update Medicine</button>
                <a href="index.php" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

<?php
$pageTitle = "Add Medicine";
require_once '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
        $stmt = $pdo->prepare("INSERT INTO medicines (name, generic_name, category_id, supplier_id, purchase_price, sale_price, stock_quantity, expiry_date, unit, min_stock_level) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $generic_name, $category_id, $supplier_id, $purchase_price, $sale_price, $stock_quantity, $expiry_date, $unit, $min_stock_level]);
        setFlash('success', 'Medicine added successfully.');
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } catch (PDOException $e) {
        $error = "Error adding medicine: " . $e->getMessage();
    }
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$suppliers = $pdo->query("SELECT * FROM suppliers")->fetchAll();
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Add New Medicine</h5>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Medicine Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Generic Name</label>
                    <input type="text" name="generic_name" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-select">
                        <?php foreach ($suppliers as $sup): ?>
                        <option value="<?php echo $sup['id']; ?>"><?php echo $sup['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Unit (e.g. Tablet, Box)</label>
                    <input type="text" name="unit" class="form-control" placeholder="Box">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Purchase Price</label>
                    <input type="number" step="0.01" name="purchase_price" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Sale Price</label>
                    <input type="number" step="0.01" name="sale_price" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Initial Stock</label>
                    <input type="number" name="stock_quantity" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Min Stock Level</label>
                    <input type="number" name="min_stock_level" class="form-control" value="10">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Expiry Date</label>
                    <input type="date" name="expiry_date" class="form-control" required>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Save Medicine</button>
                <a href="index.php" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

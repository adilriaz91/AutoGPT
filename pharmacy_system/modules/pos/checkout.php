<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';
checkAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['items'])) {
    if (!verifyCsrfToken($_POST['csrf_token'])) {
        setFlash('danger', 'CSRF token validation failed.');
        header("Location: index.php");
        exit();
    }

    $customer_id = !empty($_POST['customer_id']) ? $_POST['customer_id'] : null;
    $user_id = $_SESSION['user_id'];

    try {
        $pdo->beginTransaction();

        $total_amount = 0;
        $items_to_process = [];

        // 1. Verify items and recalculate total on server
        foreach ($_POST['items'] as $item) {
            $med_id = $item['medicine_id'];
            $qty = intval($item['qty']);

            if ($qty <= 0) continue;

            $stmt = $pdo->prepare("SELECT id, sale_price, stock_quantity FROM medicines WHERE id = ? FOR UPDATE");
            $stmt->execute([$med_id]);
            $medicine = $stmt->fetch();

            if (!$medicine) {
                throw new Exception("Medicine not found.");
            }
            if ($medicine['stock_quantity'] < $qty) {
                throw new Exception("Insufficient stock for medicine ID: " . $med_id);
            }

            $price = $medicine['sale_price'];
            $subtotal = $qty * $price;
            $total_amount += $subtotal;

            $items_to_process[] = [
                'id' => $med_id,
                'qty' => $qty,
                'price' => $price,
                'subtotal' => $subtotal
            ];
        }

        if (empty($items_to_process)) {
            throw new Exception("No valid items in cart.");
        }

        // 2. Insert Sale
        $stmt = $pdo->prepare("INSERT INTO sales (customer_id, user_id, total_amount, payable_amount) VALUES (?, ?, ?, ?)");
        $stmt->execute([$customer_id, $user_id, $total_amount, $total_amount]);
        $sale_id = $pdo->lastInsertId();

        // 3. Insert Sale Items & Update Stock
        foreach ($items_to_process as $item) {
            $stmt = $pdo->prepare("INSERT INTO sale_items (sale_id, medicine_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$sale_id, $item['id'], $item['qty'], $item['price'], $item['subtotal']]);

            $stmt = $pdo->prepare("UPDATE medicines SET stock_quantity = stock_quantity - ? WHERE id = ?");
            $stmt->execute([$item['qty'], $item['id']]);
        }

        $pdo->commit();
        setFlash('success', 'Sale completed successfully. Transaction ID: ' . $sale_id);
    } catch (Exception $e) {
        $pdo->rollBack();
        setFlash('danger', 'Error processing sale: ' . $e->getMessage());
    }
}

header("Location: index.php");
exit();
?>

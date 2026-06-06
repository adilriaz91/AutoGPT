<?php
$pageTitle = "Point of Sale";
require_once '../../includes/header.php';

$medicines = $pdo->query("SELECT * FROM medicines WHERE stock_quantity > 0 AND expiry_date > CURDATE()")->fetchAll();
$customers = $pdo->query("SELECT * FROM customers")->fetchAll();
?>

<div class="row">
    <div class="col-md-7">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Product Selection</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" id="searchMedicine" class="form-control" placeholder="Search medicine name...">
                </div>
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-sm table-hover" id="medicineTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Stock</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($medicines as $med): ?>
                            <tr data-name="<?php echo e(strtolower($med['name'])); ?>">
                                <td><?php echo e($med['name']); ?></td>
                                <td><span class="badge bg-secondary"><?php echo e($med['stock_quantity']); ?></span></td>
                                <td><?php echo e(number_format($med['sale_price'], 2)); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-success add-to-cart"
                                            data-id="<?php echo e($med['id']); ?>"
                                            data-name="<?php echo e($med['name']); ?>"
                                            data-price="<?php echo e($med['sale_price']); ?>"
                                            data-stock="<?php echo e($med['stock_quantity']); ?>">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <form action="checkout.php" method="POST" id="checkoutForm">
            <?php csrfInput(); ?>
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Cart / Billing</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select name="customer_id" class="form-select">
                            <option value="">Walk-in Customer</option>
                            <?php foreach ($customers as $cus): ?>
                            <option value="<?php echo e($cus['id']); ?>"><?php echo e($cus['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm" id="cartTable">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th width="80">Qty</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Cart items will be added here -->
                            </tbody>
                        </table>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total:</span>
                        <strong id="grandTotal">0.00</strong>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3" id="checkoutBtn" disabled>
                        <i class="bi bi-check2-circle me-1"></i> Complete Sale
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    let cart = [];

    // Search function
    $('#searchMedicine').on('keyup', function() {
        let value = $(this).val().toLowerCase();
        $('#medicineTable tbody tr').filter(function() {
            $(this).toggle($(this).data('name').indexOf(value) > -1);
        });
    });

    // Add to cart
    $('.add-to-cart').on('click', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        let price = parseFloat($(this).data('price'));
        let stock = parseInt($(this).data('stock'));

        let existing = cart.find(item => item.id === id);
        if (existing) {
            if (existing.qty < stock) {
                existing.qty++;
            } else {
                alert('Out of stock');
            }
        } else {
            cart.push({ id, name, price, qty: 1, stock });
        }
        renderCart();
    });

    // Remove from cart
    $(document).on('click', '.remove-item', function() {
        let id = $(this).data('id');
        cart = cart.filter(item => item.id !== id);
        renderCart();
    });

    // Change quantity
    $(document).on('change', '.cart-qty', function() {
        let id = $(this).data('id');
        let qty = parseInt($(this).val());
        let item = cart.find(item => item.id === id);
        if (item) {
            if (qty > item.stock) {
                alert('Only ' + item.stock + ' available');
                qty = item.stock;
            }
            if (qty < 1) qty = 1;
            item.qty = qty;
            renderCart();
        }
    });

    function renderCart() {
        let html = '';
        let total = 0;
        cart.forEach(item => {
            let subtotal = item.price * item.qty;
            total += subtotal;
            html += `
                <tr>
                    <td>${item.name} <input type="hidden" name="items[${item.id}][medicine_id]" value="${item.id}"></td>
                    <td><input type="number" name="items[${item.id}][qty]" class="form-control form-control-sm cart-qty" data-id="${item.id}" value="${item.qty}" min="1"></td>
                    <td>${subtotal.toFixed(2)}</td>
                    <td><button type="button" class="btn btn-sm btn-link text-danger remove-item" data-id="${item.id}"><i class="bi bi-x-circle"></i></button></td>
                </tr>
            `;
        });
        $('#cartTable tbody').html(html);
        $('#grandTotal').text(total.toFixed(2));
        $('#checkoutBtn').prop('disabled', cart.length === 0);
    }
});
</script>

<?php require_once '../../includes/footer.php'; ?>

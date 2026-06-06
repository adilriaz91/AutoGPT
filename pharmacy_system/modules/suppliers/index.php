<?php
$pageTitle = "Supplier Management";
require_once '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $contact = sanitize($_POST['contact_person']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);

    $stmt = $pdo->prepare("INSERT INTO suppliers (name, contact_person, phone, email) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $contact, $phone, $email]);
    setFlash('success', 'Supplier added.');
}

$suppliers = $pdo->query("SELECT * FROM suppliers")->fetchAll();
?>

<h2>Suppliers</h2>
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Add New Supplier</h5>
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Company Name</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Contact Person</label><input type="text" name="contact_person" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
                    <button type="submit" class="btn btn-primary">Add</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <thead><tr><th>Name</th><th>Contact</th><th>Phone</th></tr></thead>
                    <tbody>
                        <?php foreach($suppliers as $sup): ?>
                        <tr><td><?php echo $sup['name']; ?></td><td><?php echo $sup['contact_person']; ?></td><td><?php echo $sup['phone']; ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

<?php
$pageTitle = "Edit User";
require_once '../../includes/header.php';

if (!hasRole('Admin')) {
    header("Location: " . SITE_URL . "/index.php");
    exit();
}

$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $full_name = sanitize($_POST['full_name']);
    $role_id = $_POST['role_id'];
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $status = $_POST['status'];

    try {
        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, password = ?, role_id = ?, phone = ?, email = ?, status = ? WHERE id = ?");
            $stmt->execute([$full_name, $password, $role_id, $phone, $email, $status, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, role_id = ?, phone = ?, email = ?, status = ? WHERE id = ?");
            $stmt->execute([$full_name, $role_id, $phone, $email, $status, $id]);
        }
        setFlash('success', 'User updated successfully.');
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } catch (PDOException $e) {
        $error = "Error updating user: " . $e->getMessage();
    }
}

$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">Edit User: <?php echo e($user['username']); ?></h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?php csrfInput(); ?>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo e($user['full_name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password (Leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role_id" class="form-select" required>
                            <?php foreach ($roles as $role): ?>
                            <option value="<?php echo $role['id']; ?>" <?php echo $user['role_id'] == $role['id'] ? 'selected' : ''; ?>><?php echo e($role['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo e($user['phone']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo e($user['email']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $user['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Update User</button>
                        <a href="index.php" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

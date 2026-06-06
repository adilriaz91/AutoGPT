<?php
$pageTitle = "User Management";
require_once '../../includes/header.php';

if (!hasRole('Admin')) {
    setFlash('danger', 'Unauthorized access.');
    header("Location: " . SITE_URL . "/index.php");
    exit();
}

// Fetch Users
$stmt = $pdo->query("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.created_at DESC");
$users = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>User Management (HRM)</h2>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i> Add User</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo e($user['full_name']); ?></td>
                        <td><?php echo e($user['username']); ?></td>
                        <td><span class="badge bg-info text-dark"><?php echo e($user['role_name']); ?></span></td>
                        <td><?php echo e($user['phone']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'danger'; ?>">
                                <?php echo e(ucfirst($user['status'])); ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <?php if ($user['username'] !== 'admin' && $user['id'] != $_SESSION['user_id']): ?>
                            <a href="delete.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

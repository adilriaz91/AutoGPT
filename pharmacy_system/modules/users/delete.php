<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';
checkAuth();

$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    if (!hasRole('Admin')) {
         setFlash('danger', 'Unauthorized access.');
    } else {
        try {
            // Check if user is trying to delete themselves or admin
            $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $user = $stmt->fetch();

            if ($user && $user['username'] !== 'admin' && $id != $_SESSION['user_id']) {
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$id]);
                setFlash('success', 'User deleted successfully.');
            } else {
                setFlash('danger', 'Cannot delete admin or yourself.');
            }
        } catch (PDOException $e) {
            setFlash('danger', 'Error deleting user.');
        }
    }
}

header("Location: index.php");
exit();
?>

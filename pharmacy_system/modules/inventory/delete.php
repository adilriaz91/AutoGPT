<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';
checkAuth();

$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM medicines WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', 'Medicine deleted successfully.');
    } catch (PDOException $e) {
        setFlash('danger', 'Error deleting medicine. It might be linked to sales.');
    }
}

header("Location: index.php");
exit();
?>

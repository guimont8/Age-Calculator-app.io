<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/produtos.php');
    exit;
}

$id = $_POST['id'] ?? null;

if (!$id) {
    header('Location: /admin/produtos.php?msg=error');
    exit;
}

$pdo = getConnection();

try {
    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt->execute([$id]);
    
    header('Location: /admin/produtos.php?msg=deleted');
} catch (Exception $e) {
    header('Location: /admin/produtos.php?msg=error');
}
exit;
?>

<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /carrinho.php');
    exit;
}

$produtoId = $_POST['produto_id'] ?? null;

if (!$produtoId) {
    header('Location: /carrinho.php');
    exit;
}

$pdo = getConnection();
$usuarioId = getUserId();

$stmt = $pdo->prepare("DELETE FROM carrinho WHERE usuario_id = ? AND produto_id = ?");
$stmt->execute([$usuarioId, $produtoId]);

header('Location: /carrinho.php?msg=removed');
exit;
?>

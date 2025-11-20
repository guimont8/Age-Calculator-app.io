<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

if (!isLoggedIn()) {
    header('Location: /index.php?msg=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php');
    exit;
}

$produtoId = $_POST['produto_id'] ?? null;
$quantidade = $_POST['quantidade'] ?? 1;
$action = $_POST['action'] ?? 'add';

if (!$produtoId) {
    header('Location: /index.php');
    exit;
}

$pdo = getConnection();
$usuarioId = getUserId();

// Verificar se o produto existe e tem estoque
$stmt = $pdo->prepare("SELECT estoque FROM produtos WHERE id = ?");
$stmt->execute([$produtoId]);
$produto = $stmt->fetch();

if (!$produto || $produto['estoque'] < $quantidade) {
    header('Location: /index.php?msg=no_stock');
    exit;
}

// Verificar se já existe no carrinho
$stmt = $pdo->prepare("SELECT quantidade FROM carrinho WHERE usuario_id = ? AND produto_id = ?");
$stmt->execute([$usuarioId, $produtoId]);
$itemExistente = $stmt->fetch();

if ($itemExistente) {
    // Atualizar quantidade
    if ($action === 'update') {
        $novaQuantidade = $quantidade;
    } else {
        $novaQuantidade = $itemExistente['quantidade'] + $quantidade;
    }
    
    // Verificar estoque
    if ($novaQuantidade > $produto['estoque']) {
        $novaQuantidade = $produto['estoque'];
    }
    
    $stmt = $pdo->prepare("UPDATE carrinho SET quantidade = ? WHERE usuario_id = ? AND produto_id = ?");
    $stmt->execute([$novaQuantidade, $usuarioId, $produtoId]);
    
    $msg = $action === 'update' ? 'updated' : 'added';
} else {
    // Adicionar novo item
    $stmt = $pdo->prepare("INSERT INTO carrinho (usuario_id, produto_id, quantidade) VALUES (?, ?, ?)");
    $stmt->execute([$usuarioId, $produtoId, $quantidade]);
    $msg = 'added';
}

if ($action === 'update') {
    header('Location: /carrinho.php?msg=' . $msg);
} else {
    header('Location: /index.php?msg=' . $msg);
}
exit;
?>

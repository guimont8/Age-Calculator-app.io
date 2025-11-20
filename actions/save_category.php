<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/categorias.php');
    exit;
}

$id = $_POST['id'] ?? null;
$nome = $_POST['nome'] ?? '';
$descricao = $_POST['descricao'] ?? '';

if (empty($nome)) {
    header('Location: /admin/categorias.php?msg=error');
    exit;
}

$pdo = getConnection();

try {
    if ($id) {
        // Atualizar categoria existente
        $stmt = $pdo->prepare("UPDATE categorias SET nome = ?, descricao = ? WHERE id = ?");
        $stmt->execute([$nome, $descricao, $id]);
    } else {
        // Criar nova categoria
        $stmt = $pdo->prepare("INSERT INTO categorias (nome, descricao) VALUES (?, ?)");
        $stmt->execute([$nome, $descricao]);
    }
    
    header('Location: /admin/categorias.php?msg=saved');
} catch (Exception $e) {
    header('Location: /admin/categorias.php?msg=error');
}
exit;
?>

<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/produtos.php');
    exit;
}

$id = $_POST['id'] ?? null;
$nome = $_POST['nome'] ?? '';
$descricao = $_POST['descricao'] ?? '';
$preco = $_POST['preco'] ?? 0;
$estoque = $_POST['estoque'] ?? 0;
$categoriaId = $_POST['categoria_id'] ?? null;
$imagemUrl = $_POST['imagem_url'] ?? '';

if (empty($nome) || empty($descricao) || !$categoriaId) {
    header('Location: /admin/produtos.php?msg=error');
    exit;
}

$pdo = getConnection();

try {
    if ($id) {
        // Atualizar produto existente
        $stmt = $pdo->prepare("
            UPDATE produtos 
            SET nome = ?, descricao = ?, preco = ?, estoque = ?, categoria_id = ?, imagem_url = ?
            WHERE id = ?
        ");
        $stmt->execute([$nome, $descricao, $preco, $estoque, $categoriaId, $imagemUrl, $id]);
    } else {
        // Criar novo produto
        $usuarioId = getUserId();
        $stmt = $pdo->prepare("
            INSERT INTO produtos (nome, descricao, preco, estoque, categoria_id, usuario_id, imagem_url) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$nome, $descricao, $preco, $estoque, $categoriaId, $usuarioId, $imagemUrl]);
    }
    
    header('Location: /admin/produtos.php?msg=saved');
} catch (Exception $e) {
    header('Location: /admin/produtos.php?msg=error');
}
exit;
?>

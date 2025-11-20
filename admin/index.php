<?php
$pageTitle = 'Admin - Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

requireAdmin();

$pdo = getConnection();

// Estatísticas
$totalUsuarios = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
$totalProdutos = $pdo->query("SELECT COUNT(*) FROM produtos")->fetchColumn();
$totalCategorias = $pdo->query("SELECT COUNT(*) FROM categorias")->fetchColumn();
$totalCarrinhos = $pdo->query("SELECT COUNT(DISTINCT usuario_id) FROM carrinho")->fetchColumn();
?>

<div class="admin-page">
    <h2>Dashboard Administrativo</h2>
    
    <div class="admin-stats">
        <div class="stat-card">
            <h3>Usuários</h3>
            <p class="stat-number"><?php echo $totalUsuarios; ?></p>
        </div>
        <div class="stat-card">
            <h3>Produtos</h3>
            <p class="stat-number"><?php echo $totalProdutos; ?></p>
        </div>
        <div class="stat-card">
            <h3>Categorias</h3>
            <p class="stat-number"><?php echo $totalCategorias; ?></p>
        </div>
        <div class="stat-card">
            <h3>Carrinhos Ativos</h3>
            <p class="stat-number"><?php echo $totalCarrinhos; ?></p>
        </div>
    </div>
    
    <div class="admin-menu">
        <a href="/admin/produtos.php" class="admin-menu-item">
            <h3>📦 Gerenciar Produtos</h3>
            <p>Adicionar, editar e remover produtos</p>
        </a>
        <a href="/admin/categorias.php" class="admin-menu-item">
            <h3>🏷️ Gerenciar Categorias</h3>
            <p>Adicionar e editar categorias</p>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

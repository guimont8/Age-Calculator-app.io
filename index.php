<?php
$pageTitle = 'Produtos - Loja de Camisas';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/database.php';

$pdo = getConnection();

// Buscar categorias
$stmtCategorias = $pdo->query("SELECT * FROM categorias ORDER BY nome");
$categorias = $stmtCategorias->fetchAll();

// Filtro por categoria
$categoriaFiltro = $_GET['categoria'] ?? null;

// Buscar produtos
if ($categoriaFiltro) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.nome as categoria_nome, u.nome as vendedor_nome 
        FROM produtos p 
        JOIN categorias c ON p.categoria_id = c.id 
        JOIN usuarios u ON p.usuario_id = u.id 
        WHERE p.categoria_id = ?
        ORDER BY p.data_criacao DESC
    ");
    $stmt->execute([$categoriaFiltro]);
} else {
    $stmt = $pdo->query("
        SELECT p.*, c.nome as categoria_nome, u.nome as vendedor_nome 
        FROM produtos p 
        JOIN categorias c ON p.categoria_id = c.id 
        JOIN usuarios u ON p.usuario_id = u.id 
        ORDER BY p.data_criacao DESC
    ");
}
$produtos = $stmt->fetchAll();
?>

<div class="produtos-page">
    <h2>Nossos Produtos</h2>
    
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <?php 
            if ($_GET['msg'] === 'added') echo 'Produto adicionado ao carrinho!';
            if ($_GET['msg'] === 'login') echo 'Faça login para adicionar produtos ao carrinho.';
            ?>
        </div>
    <?php endif; ?>
    
    <div class="categorias-filtro">
        <a href="/index.php" class="categoria-btn <?php echo !$categoriaFiltro ? 'active' : ''; ?>">Todas</a>
        <?php foreach ($categorias as $cat): ?>
            <a href="/index.php?categoria=<?php echo $cat['id']; ?>" 
               class="categoria-btn <?php echo $categoriaFiltro == $cat['id'] ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($cat['nome']); ?>
            </a>
        <?php endforeach; ?>
    </div>
    
    <div class="produtos-grid">
        <?php if (empty($produtos)): ?>
            <p class="no-products">Nenhum produto encontrado nesta categoria.</p>
        <?php else: ?>
            <?php foreach ($produtos as $produto): ?>
                <div class="produto-card">
                    <div class="produto-imagem">
                        <img src="<?php echo htmlspecialchars($produto['imagem_url']); ?>" 
                             alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                    </div>
                    <div class="produto-info">
                        <h3><?php echo htmlspecialchars($produto['nome']); ?></h3>
                        <p class="produto-categoria"><?php echo htmlspecialchars($produto['categoria_nome']); ?></p>
                        <p class="produto-descricao"><?php echo htmlspecialchars($produto['descricao']); ?></p>
                        <div class="produto-footer">
                            <span class="produto-preco">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></span>
                            <span class="produto-estoque">Estoque: <?php echo $produto['estoque']; ?></span>
                        </div>
                        <?php if ($produto['estoque'] > 0): ?>
                            <form action="/actions/add_to_cart.php" method="POST" class="add-cart-form">
                                <input type="hidden" name="produto_id" value="<?php echo $produto['id']; ?>">
                                <button type="submit" class="btn btn-primary">Adicionar ao Carrinho</button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-disabled" disabled>Sem Estoque</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

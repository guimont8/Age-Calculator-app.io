<?php
$pageTitle = 'Admin - Produtos';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

requireAdmin();

$pdo = getConnection();

// Buscar categorias para o formulário
$stmtCategorias = $pdo->query("SELECT * FROM categorias ORDER BY nome");
$categorias = $stmtCategorias->fetchAll();

// Buscar todos os produtos
$stmt = $pdo->query("
    SELECT p.*, c.nome as categoria_nome, u.nome as vendedor_nome 
    FROM produtos p 
    JOIN categorias c ON p.categoria_id = c.id 
    JOIN usuarios u ON p.usuario_id = u.id 
    ORDER BY p.data_criacao DESC
");
$produtos = $stmt->fetchAll();

// Produto para edição
$produtoEdit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $produtoEdit = $stmt->fetch();
}
?>

<div class="admin-page">
    <h2>Gerenciar Produtos</h2>
    
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <?php 
            if ($_GET['msg'] === 'saved') echo 'Produto salvo com sucesso!';
            if ($_GET['msg'] === 'deleted') echo 'Produto excluído com sucesso!';
            if ($_GET['msg'] === 'error') echo 'Erro ao processar a operação.';
            ?>
        </div>
    <?php endif; ?>
    
    <div class="admin-content">
        <div class="admin-form-section">
            <h3><?php echo $produtoEdit ? 'Editar Produto' : 'Adicionar Novo Produto'; ?></h3>
            <form action="/actions/save_product.php" method="POST" class="admin-form">
                <?php if ($produtoEdit): ?>
                    <input type="hidden" name="id" value="<?php echo $produtoEdit['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="nome">Nome do Produto:</label>
                    <input type="text" id="nome" name="nome" required 
                           value="<?php echo htmlspecialchars($produtoEdit['nome'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="descricao">Descrição:</label>
                    <textarea id="descricao" name="descricao" rows="3" required><?php echo htmlspecialchars($produtoEdit['descricao'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="preco">Preço (R$):</label>
                        <input type="number" id="preco" name="preco" step="0.01" min="0" required 
                               value="<?php echo $produtoEdit['preco'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="estoque">Estoque:</label>
                        <input type="number" id="estoque" name="estoque" min="0" required 
                               value="<?php echo $produtoEdit['estoque'] ?? '0'; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="categoria_id">Categoria:</label>
                    <select id="categoria_id" name="categoria_id" required>
                        <option value="">Selecione uma categoria</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" 
                                    <?php echo ($produtoEdit && $produtoEdit['categoria_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nome']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="imagem_url">URL da Imagem:</label>
                    <input type="url" id="imagem_url" name="imagem_url" 
                           value="<?php echo htmlspecialchars($produtoEdit['imagem_url'] ?? ''); ?>"
                           placeholder="https://exemplo.com/imagem.jpg">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $produtoEdit ? 'Atualizar Produto' : 'Adicionar Produto'; ?>
                    </button>
                    <?php if ($produtoEdit): ?>
                        <a href="/admin/produtos.php" class="btn btn-secondary">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <div class="admin-list-section">
            <h3>Produtos Cadastrados</h3>
            <div class="produtos-list">
                <?php foreach ($produtos as $produto): ?>
                    <div class="produto-item-admin">
                        <img src="<?php echo htmlspecialchars($produto['imagem_url']); ?>" 
                             alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                        <div class="produto-item-info">
                            <h4><?php echo htmlspecialchars($produto['nome']); ?></h4>
                            <p><?php echo htmlspecialchars($produto['categoria_nome']); ?></p>
                            <p><strong>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></strong></p>
                            <p>Estoque: <?php echo $produto['estoque']; ?> | Vendedor: <?php echo htmlspecialchars($produto['vendedor_nome']); ?></p>
                        </div>
                        <div class="produto-item-actions">
                            <a href="/admin/produtos.php?edit=<?php echo $produto['id']; ?>" class="btn btn-small btn-secondary">Editar</a>
                            <form action="/actions/delete_product.php" method="POST" style="display: inline;" 
                                  onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                                <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
                                <button type="submit" class="btn btn-small btn-danger">Excluir</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

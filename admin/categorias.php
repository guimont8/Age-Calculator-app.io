<?php
$pageTitle = 'Admin - Categorias';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

requireAdmin();

$pdo = getConnection();

// Buscar todas as categorias
$stmt = $pdo->query("
    SELECT c.*, COUNT(p.id) as total_produtos 
    FROM categorias c 
    LEFT JOIN produtos p ON c.id = p.categoria_id 
    GROUP BY c.id 
    ORDER BY c.nome
");
$categorias = $stmt->fetchAll();

// Categoria para edição
$categoriaEdit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categorias WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $categoriaEdit = $stmt->fetch();
}
?>

<div class="admin-page">
    <h2>Gerenciar Categorias</h2>
    
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <?php 
            if ($_GET['msg'] === 'saved') echo 'Categoria salva com sucesso!';
            if ($_GET['msg'] === 'error') echo 'Erro ao processar a operação.';
            ?>
        </div>
    <?php endif; ?>
    
    <div class="admin-content">
        <div class="admin-form-section">
            <h3><?php echo $categoriaEdit ? 'Editar Categoria' : 'Adicionar Nova Categoria'; ?></h3>
            <form action="/actions/save_category.php" method="POST" class="admin-form">
                <?php if ($categoriaEdit): ?>
                    <input type="hidden" name="id" value="<?php echo $categoriaEdit['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="nome">Nome da Categoria:</label>
                    <input type="text" id="nome" name="nome" required 
                           value="<?php echo htmlspecialchars($categoriaEdit['nome'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="descricao">Descrição:</label>
                    <textarea id="descricao" name="descricao" rows="3"><?php echo htmlspecialchars($categoriaEdit['descricao'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $categoriaEdit ? 'Atualizar Categoria' : 'Adicionar Categoria'; ?>
                    </button>
                    <?php if ($categoriaEdit): ?>
                        <a href="/admin/categorias.php" class="btn btn-secondary">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <div class="admin-list-section">
            <h3>Categorias Cadastradas</h3>
            <div class="categorias-list">
                <?php foreach ($categorias as $categoria): ?>
                    <div class="categoria-item-admin">
                        <div class="categoria-item-info">
                            <h4><?php echo htmlspecialchars($categoria['nome']); ?></h4>
                            <p><?php echo htmlspecialchars($categoria['descricao']); ?></p>
                            <p class="categoria-stats"><?php echo $categoria['total_produtos']; ?> produto(s)</p>
                        </div>
                        <div class="categoria-item-actions">
                            <a href="/admin/categorias.php?edit=<?php echo $categoria['id']; ?>" class="btn btn-small btn-secondary">Editar</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
$pageTitle = 'Carrinho - Loja de Camisas';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/database.php';

requireLogin();

$pdo = getConnection();
$usuarioId = getUserId();

// Buscar itens do carrinho
$stmt = $pdo->prepare("
    SELECT c.*, p.nome, p.preco, p.imagem_url, p.estoque,
           (c.quantidade * p.preco) as subtotal
    FROM carrinho c
    JOIN produtos p ON c.produto_id = p.id
    WHERE c.usuario_id = ?
    ORDER BY c.data_adicao DESC
");
$stmt->execute([$usuarioId]);
$itens = $stmt->fetchAll();

// Calcular total
$total = 0;
foreach ($itens as $item) {
    $total += $item['subtotal'];
}
?>

<div class="carrinho-page">
    <h2>Meu Carrinho</h2>
    
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <?php 
            if ($_GET['msg'] === 'removed') echo 'Item removido do carrinho!';
            if ($_GET['msg'] === 'updated') echo 'Quantidade atualizada!';
            ?>
        </div>
    <?php endif; ?>
    
    <?php if (empty($itens)): ?>
        <div class="carrinho-vazio">
            <p>Seu carrinho está vazio.</p>
            <a href="/index.php" class="btn btn-primary">Ver Produtos</a>
        </div>
    <?php else: ?>
        <div class="carrinho-container">
            <div class="carrinho-itens">
                <?php foreach ($itens as $item): ?>
                    <div class="carrinho-item">
                        <img src="<?php echo htmlspecialchars($item['imagem_url']); ?>" 
                             alt="<?php echo htmlspecialchars($item['nome']); ?>"
                             class="item-imagem">
                        <div class="item-info">
                            <h3><?php echo htmlspecialchars($item['nome']); ?></h3>
                            <p class="item-preco">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></p>
                            <p class="item-estoque">Estoque disponível: <?php echo $item['estoque']; ?></p>
                        </div>
                        <div class="item-quantidade">
                            <form action="/actions/add_to_cart.php" method="POST" style="display: inline;">
                                <input type="hidden" name="produto_id" value="<?php echo $item['produto_id']; ?>">
                                <input type="hidden" name="action" value="update">
                                <label>Qtd:</label>
                                <input type="number" name="quantidade" value="<?php echo $item['quantidade']; ?>" 
                                       min="1" max="<?php echo $item['estoque']; ?>" class="quantidade-input">
                                <button type="submit" class="btn btn-small">Atualizar</button>
                            </form>
                        </div>
                        <div class="item-subtotal">
                            <strong>R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></strong>
                        </div>
                        <div class="item-remover">
                            <form action="/actions/remove_from_cart.php" method="POST">
                                <input type="hidden" name="produto_id" value="<?php echo $item['produto_id']; ?>">
                                <button type="submit" class="btn btn-danger btn-small">Remover</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="carrinho-resumo">
                <h3>Resumo do Pedido</h3>
                <div class="resumo-linha">
                    <span>Subtotal:</span>
                    <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
                </div>
                <div class="resumo-linha resumo-total">
                    <span><strong>Total:</strong></span>
                    <span><strong>R$ <?php echo number_format($total, 2, ',', '.'); ?></strong></span>
                </div>
                <button class="btn btn-success btn-block" onclick="alert('Funcionalidade de pagamento não implementada (projeto de estudo)')">
                    Finalizar Compra
                </button>
                <a href="/index.php" class="btn btn-secondary btn-block">Continuar Comprando</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

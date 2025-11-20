<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Loja de Camisas'; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo"><a href="/index.php">🛍️ Loja de Camisas</a></h1>
                <nav class="main-nav">
                    <a href="/index.php">Produtos</a>
                    <?php if (isLoggedIn()): ?>
                        <a href="/carrinho.php">🛒 Carrinho</a>
                        <?php if (isAdmin()): ?>
                            <a href="/admin/index.php">Admin</a>
                        <?php endif; ?>
                        <span class="user-info">Olá, <?php echo htmlspecialchars(getUserName()); ?></span>
                        <a href="/logout.php">Sair</a>
                    <?php else: ?>
                        <a href="/login.php">Entrar</a>
                        <a href="/register.php">Cadastrar</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>
    <main class="main-content">
        <div class="container">

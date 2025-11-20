<?php
// Funções de autenticação e sessão

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

// Verifica se o usuário está logado
function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

// Verifica se o usuário é admin
function isAdmin() {
    return isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin';
}

// Obtém o ID do usuário logado
function getUserId() {
    return $_SESSION['usuario_id'] ?? null;
}

// Obtém o nome do usuário logado
function getUserName() {
    return $_SESSION['usuario_nome'] ?? null;
}

// Obtém o tipo do usuário logado
function getUserType() {
    return $_SESSION['usuario_tipo'] ?? null;
}

// Redireciona se não estiver logado
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

// Redireciona se não for admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: /index.php');
        exit;
    }
}

// Realiza o login do usuário
function login($email, $senha) {
    $pdo = getConnection();
    
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();
    
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_email'] = $usuario['email'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];
        return true;
    }
    
    return false;
}

// Realiza o logout do usuário
function logout() {
    session_destroy();
    header('Location: /login.php');
    exit;
}

// Registra um novo usuário
function register($nome, $email, $senha) {
    $pdo = getConnection();
    
    // Verifica se o email já existe
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        return false; // Email já cadastrado
    }
    
    // Cria o novo usuário
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, 'comum')");
    
    return $stmt->execute([$nome, $email, $senhaHash]);
}

// Verifica se o usuário pode editar um produto
function canEditProduct($produtoId) {
    if (isAdmin()) {
        return true;
    }
    
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT usuario_id FROM produtos WHERE id = ?");
    $stmt->execute([$produtoId]);
    $produto = $stmt->fetch();
    
    return $produto && $produto['usuario_id'] == getUserId();
}
?>

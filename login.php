<?php
$pageTitle = 'Login - Loja de Camisas';
require_once __DIR__ . '/includes/header.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    
    if (empty($email) || empty($senha)) {
        $erro = 'Por favor, preencha todos os campos.';
    } else {
        if (login($email, $senha)) {
            header('Location: /index.php');
            exit;
        } else {
            $erro = 'Email ou senha incorretos.';
        }
    }
}
?>

<div class="auth-page">
    <div class="auth-container">
        <h2>Entrar</h2>
        
        <?php if ($erro): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Entrar</button>
        </form>
        
        <p class="auth-link">
            Não tem uma conta? <a href="/register.php">Cadastre-se aqui</a>
        </p>
        
        <div class="demo-credentials">
            <p><strong>Credenciais de teste:</strong></p>
            <p>Admin: admin@loja.com / 123456</p>
            <p>Usuário: joao@email.com / 123456</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

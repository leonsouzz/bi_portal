<?php
require_once __DIR__ . '/app.php';

$auth = new Auth();

if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email']    ?? '';
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm']  ?? '';
    $setor    = $_POST['setor']    ?? '';

    if ($password !== $confirm) {
        $error = 'As senhas não coincidem';
    } elseif (strlen($password) < 6) {
        $error = 'A senha deve ter no mínimo 6 caracteres';
    } elseif (empty($setor)) {
        $error = 'O setor é obrigatório';
    } else {
        $userModel = new User();
        $result = $userModel->create($email, $password, $setor, 'user');
        
        if ($result['success']) {
            $success = 'Conta criada com sucesso! Você já pode fazer login.';
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta - Vianense Supermercados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-card card">
    <div class="logo-container">
        <img src="Vianense.png">
    </div>

    <h1>Criar nova conta</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required autofocus placeholder="seu@email.com">
        </div>

        <div class="form-group">
            <label>Setor</label>
            <input type="text" name="setor" required placeholder="Ex: Financeiro, TI, RH, Vendas">
        </div>

        <div class="form-group">
            <label>Senha</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" required minlength="6" placeholder="Mínimo 6 caracteres">
                <button type="button" class="toggle-password" onclick="togglePassword('password')" title="Mostrar/Ocultar senha">
                    👁️
                </button>
            </div>
        </div>

        <div class="form-group">
            <label>Confirmar senha</label>
            <div class="password-wrapper">
                <input type="password" name="confirm" id="confirm" required minlength="6" placeholder="Digite a senha novamente">
                <button type="button" class="toggle-password" onclick="togglePassword('confirm')" title="Mostrar/Ocultar senha">
                    👁️
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Criar conta</button>
    </form>

    <p class="text-center mt-20">
        Já tem uma conta? <a href="index.php">Faça login</a>
    </p>
</div>

<script>
function togglePassword(id) {
    const input = document.getElementById(id);
    const button = input.nextElementSibling;
    
    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = '🔒';
    } else {
        input.type = 'password';
        button.textContent = '👁️';
    }
}
</script>
</body>
</html>

<?php
require_once __DIR__ . '/app.php';

$auth = new Auth();

if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email']    ?? '';
    $password = $_POST['password'] ?? '';

    $result = $auth->login($email, $password);

    if ($result['success']) {
        if (($result['user']['role'] ?? 'user') === 'admin') {
            header('Location: admin.php');
        } else {
            header('Location: dashboard.php');
        }
        exit;
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Vianense Supermercados</title>
    <link rel="icon" type="image/png" href="Vianense.png">
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">
<div class="login-card card">
    <div class="logo-container">
        <img src="Vianense.png">
    </div>

    <h1>Bem-vindo de volta!</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required autofocus placeholder="seu@email.com">
        </div>
        <div class="form-group">
            <label>Senha</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" required minlength="6" placeholder="Digite sua senha">
                <button type="button" class="toggle-password" onclick="togglePassword('password')" title="Mostrar/Ocultar senha">
                    👁️
                </button>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Entrar</button>
    </form>

    <p style="text-align:center; margin-top:16px; font-size:14px;">
        <a href="forgot-password.php" style="color:#6366f1; text-decoration:none;">Esqueceu sua senha?</a>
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

<?php
require_once __DIR__ . '/app.php';

$message = '';
$message_type = '';

// --- PROCESSAMENTO DO FORMULÁRIO (PHP) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebe o token que o Javascript capturou e a nova senha
    $accessToken = $_POST['access_token'] ?? '';
    $newPassword = $_POST['password'] ?? '';

    if (empty($accessToken)) {
        $message = 'Erro: Token de segurança inválido ou expirado. Solicite uma nova recuperação.';
        $message_type = 'error';
    } elseif (strlen($newPassword) < 6) {
        $message = 'A senha deve ter no mínimo 6 caracteres.';
        $message_type = 'error';
    } else {
        // --- ATUALIZAÇÃO NO SUPABASE ---
        // Endpoint /user com método PUT serve para atualizar o próprio usuário logado
        $url = rtrim(SUPABASE_URL, '/') . '/auth/v1/user';
        
        $data = json_encode(['password' => $newPassword]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => 'PUT', // Importante: Método PUT para atualização
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'apikey: ' . SUPABASE_ANON_KEY,
                // AQUI ESTÁ A MÁGICA: Usamos o token do e-mail para autorizar a mudança
                'Authorization: Bearer ' . $accessToken, 
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS     => $data,
            // Correção SSL para ambiente local
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            $message = 'Senha alterada com sucesso! Redirecionando para o login...';
            $message_type = 'success';
            // Redireciona após 3 segundos
            header("refresh:3;url=index.php"); 
        } else {
            // Decodifica o erro para mostrar ao usuário
            $json = json_decode($response, true);
            $errorMsg = $json['msg'] ?? $json['error_description'] ?? 'Erro desconhecido.';
            $message = "Não foi possível alterar a senha: $errorMsg";
            $message_type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Senha - BI Portal</title>
    <link rel="icon" type="image/png" href="Vianense.png">
    <link rel="stylesheet" href="style.css?v=11">
    <script>
        // --- SCRIPT PARA CAPTURAR O TOKEN DA URL ---
        window.onload = function() {
            // A URL chega como: .../reset-password.php#access_token=TOKEN_AQUI&...
            // O PHP não vê o hash (#), então o JS precisa pegar.
            const hash = window.location.hash.substring(1); 
            const params = new URLSearchParams(hash);
            const accessToken = params.get('access_token');
            const type = params.get('type'); // Deve ser 'recovery'

            // Se achou o token, coloca no campo hidden
            if (accessToken) {
                const inputToken = document.getElementById('access_token');
                if (inputToken) {
                    inputToken.value = accessToken;
                }
                
                // (Opcional) Limpa a URL visualmente para ficar mais bonita
                window.history.replaceState(null, null, window.location.pathname);
            } else {
                // Se não tiver token e não foi um POST, provavelmente o link está errado
                // Mas deixamos passar pois o PHP vai validar o POST depois
            }
        };
    </script>
</head>
<body class="auth-body">
<div class="login-card">
    <div class="logo-container">
        <img src="Vianense.png" alt="Logo">
    </div>

    <h1 style="color: #1f2937; font-size: 24px; font-weight: 600; margin: 24px 0 8px 0; text-align: center;">Criar Nova Senha</h1>

    <?php if ($message): ?>
        <div class="alert <?= $message_type === 'success' ? 'alert-success' : 'alert-error' ?>" style="margin-bottom: 20px; padding: 12px; border-radius: 6px; font-size: 14px;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- Esconde o formulário se já tiver sucesso -->
    <?php if ($message_type !== 'success'): ?>
    <form method="post" style="width: 100%;">
        <!-- O TOKEN VAI AQUI (Preenchido via Javascript) -->
        <input type="hidden" name="access_token" id="access_token">

        <div class="form-group" style="margin-bottom: 20px;">
            <label for="password" style="display: block; margin-bottom: 8px; color: #374151; font-size: 14px; font-weight: 500;">Nova Senha</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                required 
                minlength="6"
                placeholder="Mínimo 6 caracteres"
                style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;"
            >
        </div>

        <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; background: #10b981; color: white; border: none; border-radius: 6px; font-size: 15px; font-weight: 500; cursor: pointer; margin-bottom: 16px;">
            Salvar Nova Senha
        </button>
    </form>
    <?php endif; ?>
    
    <p style="text-align: center; margin-top: 16px; font-size: 14px;">
        <a href="index.php" style="color: #6366f1; text-decoration: none; font-weight: 500;">Cancelar e voltar</a>
    </p>
</div>
</body>
</html>
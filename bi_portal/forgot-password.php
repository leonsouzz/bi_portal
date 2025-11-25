<?php
// Carrega as configurações do app (onde estão as constantes do Supabase)
require_once __DIR__ . '/app.php';

// --- MODO DE DIAGNÓSTICO ---
// Mude para true para ver erros reais na tela. Mude para false quando for colocar em produção.
$modo_debug = true;

// --- INTEGRAÇÃO DO PHPMAILER ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Correção de caminho robusta
$phpmailerPath = __DIR__ . '/PHPMailer';

if (file_exists($phpmailerPath . '/src/Exception.php')) {
    require_once $phpmailerPath . '/src/Exception.php';
    require_once $phpmailerPath . '/src/PHPMailer.php';
    require_once $phpmailerPath . '/src/SMTP.php';
} elseif (file_exists($phpmailerPath . '/Exception.php')) {
    require_once $phpmailerPath . '/Exception.php';
    require_once $phpmailerPath . '/PHPMailer.php';
    require_once $phpmailerPath . '/SMTP.php';
} else {
    die('<div style="color:red; padding:20px; border:1px solid red;">Erro: Pasta PHPMailer não encontrada em ' . $phpmailerPath . '</div>');
}

// --- FUNÇÃO DE ENVIO DE E-MAIL ---
function enviarEmail($destinatario, $assunto, $mensagem) {
    global $modo_debug; // Permite acessar a variável global
    $mail = new PHPMailer(true);
    
    try {
        if ($modo_debug) {
            // Em modo debug, habilita log detalhado no navegador
            // $mail->SMTPDebug = SMTP::DEBUG_SERVER; 
            // Comentado para não quebrar o layout, mas você pode descomentar se o erro for no envio SMTP
        }

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'recuperasenhabiportal@gmail.com';
        $mail->Password   = 'clemmkhmzmebjlao'; // Senha de App
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('recuperasenhabiportal@gmail.com', 'BI Portal Vianense');
        $mail->addAddress($destinatario);

        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = $mensagem;
        $mail->AltBody = strip_tags($mensagem);

        $mail->send();
        return true;
        
    } catch (Exception $e) {
        if ($modo_debug) {
            // Mostra erro na tela se estiver em debug
            echo "<div style='color:red; border:1px solid red; padding:10px; margin:10px;'>Erro PHPMailer: " . $mail->ErrorInfo . "</div>";
        }
        error_log("ERRO PHPMailer: " . $mail->ErrorInfo);
        return false;
    }
}

// --- CONFIGURAÇÃO DA CHAVE ADMIN (SERVICE_ROLE) ---
if (!defined('SUPABASE_SERVICE_ROLE_KEY')) {
    // ATENÇÃO: Você DEVE colocar sua chave service_role aqui
    define('SUPABASE_SERVICE_ROLE_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1xa21qc2Z5Z2N6amt5dXFtdXNrIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc2MzQzNDQwMSwiZXhwIjoyMDc5MDEwNDAxfQ.6yejWD4hdya1YtYYXMkhBdC8uiyGFZLQxj2dVw8UHr0'); 
}

$message = null;
$message_type = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verifica se a chave foi configurada
    if (defined('SUPABASE_SERVICE_ROLE_KEY') && strpos(SUPABASE_SERVICE_ROLE_KEY, 'SUA_CHAVE') !== false) {
        $message = 'ERRO DE CONFIGURAÇÃO: A chave SERVICE_ROLE_KEY ainda não foi definida no código.';
        $message_type = 'error';
    } else {
        $raw_email = $_POST['email'] ?? '';
        $email = preg_replace('/[^a-zA-Z0-9@._+-]/', '', $raw_email);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'E-mail inválido.';
            $message_type = 'error';
        } else {
            // 1. GERA O LINK NO SUPABASE (Admin API)
            $baseUrl = rtrim(SUPABASE_URL, '/');
            $url = $baseUrl . '/auth/v1/admin/generate_link';

            $data = [
                'type' => 'recovery',
                'email' => $email,
                'redirect_to' => 'http://bi-portal/reset-password.php'
            ];
            $payload = json_encode($data);

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => [
                    'apikey: ' . SUPABASE_SERVICE_ROLE_KEY,
                    'Authorization: Bearer ' . SUPABASE_SERVICE_ROLE_KEY,
                    'Content-Type: application/json',
                ],
                CURLOPT_POSTFIELDS     => $payload,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => 0,
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $jsonResp = json_decode($response, true);

            // 2. ENVIA O E-MAIL SE O LINK FOI GERADO
            if ($httpCode >= 200 && $httpCode < 300 && isset($jsonResp['action_link'])) {
                $linkRecuperacao = $jsonResp['action_link'];
                
                $corpoEmail = "
                <div style='font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #eee; padding: 20px; border-radius: 8px;'>
                    <h2 style='color: #10b981; text-align: center;'>Recuperação de Senha</h2>
                    <p>Olá,</p>
                    <p>Recebemos uma solicitação para redefinir a senha do <strong>BI Portal Vianense</strong>.</p>
                    <p>Clique no botão abaixo para criar uma nova senha:</p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='{$linkRecuperacao}' style='background-color: #10b981; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Redefinir Minha Senha</a>
                    </div>
                    <p style='font-size: 12px; color: #666;'>Se não foi você, ignore este e-mail.</p>
                </div>";

                if (enviarEmail($email, 'Redefinição de Senha - BI Portal', $corpoEmail)) {
                    $message = 'E-mail enviado com sucesso! (Verifique Spam)';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao enviar o e-mail via Gmail.';
                    $message_type = 'error';
                }
            } else {
                // FALLBACK: Se o Supabase não retornou o link (usuário não existe ou erro de chave)
                
                if ($modo_debug) {
                    // MODO DEBUG: Mostra o erro real do Supabase
                    $msgErroSupabase = $jsonResp['msg'] ?? $jsonResp['error_description'] ?? $jsonResp['message'] ?? 'Erro desconhecido';
                    $message = "ERRO SUPABASE ($httpCode): $msgErroSupabase";
                    $message_type = 'error';
                } else {
                    // MODO PRODUÇÃO: Mensagem genérica de segurança
                    $message = 'Se o e-mail estiver cadastrado, as instruções foram enviadas.';
                    $message_type = 'success';
                }
                
                if ($httpCode >= 400) {
                    error_log("Erro Supabase Admin ($httpCode): " . $response);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar senha - BI Portal</title>
    <link rel="icon" type="image/png" href="Vianense.png">
    <link rel="stylesheet" href="style.css?v=11">
</head>
<body class="auth-body">
<div class="login-card">
    <div class="logo-container">
        <img src="Vianense.png">
    </div>

    <h1 style="color: #1f2937; font-size: 24px; font-weight: 600; margin: 24px 0 8px 0; text-align: center;">Recuperar senha</h1>
    
    <p style="font-size: 14px; color: #6b7280; text-align: center; margin-bottom: 24px; line-height: 1.5;">
        Informe o e-mail cadastrado no portal.<br>
        Enviaremos um link personalizado para você.
    </p>

    <?php if ($message): ?>
        <div class="alert <?= $message_type === 'success' ? 'alert-success' : 'alert-error' ?>" style="margin-bottom: 20px; padding: 12px; border-radius: 6px; font-size: 14px;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="post" style="width: 100%;">
        <div class="form-group" style="margin-bottom: 20px;">
            <label for="email" style="display: block; margin-bottom: 8px; color: #374151; font-size: 14px; font-weight: 500;">E-mail cadastrado</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                required 
                placeholder="seu.email@empresa.com.br"
                oninput="this.value = this.value.toLowerCase().replace(/[^a-z0-9@._+-]/g, '')"
                style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;"
            >
        </div>

        <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; background: #10b981; color: white; border: none; border-radius: 6px; font-size: 15px; font-weight: 500; cursor: pointer; margin-bottom: 16px;">
            Enviar link de recuperação
        </button>
    </form>

    <p style="text-align: center; margin-top: 16px; font-size: 14px;">
        <a href="index.php" style="color: #6366f1; text-decoration: none; font-weight: 500;">← Voltar ao login</a>
    </p>
</div>
</body>
</html>
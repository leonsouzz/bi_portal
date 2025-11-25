<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Ajuste os caminhos dos requires conforme sua estrutura de pastas
require_once __DIR__ . '/../PHPMailer/Exception.php';
require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/SMTP.php';

function enviarEmail($destinatario, $assunto, $mensagem) {
    $mail = new PHPMailer(true);
    
    try {
        // Configurações do servidor SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'recuperasenhabiportal@gmail.com';
        $mail->Password   = 'clemmkhmzmebjlao'; // Senha de App (sem espaços)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Remetente
        $mail->setFrom('recuperasenhabiportal@gmail.com', 'BI Portal Vianense');
        $mail->addAddress($destinatario);

        // Conteúdo
        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = $mensagem;
        $mail->AltBody = strip_tags($mensagem); // Versão texto simples

        $mail->send();
        return true;
        
    } catch (Exception $e) {
        // Em produção, gravamos no log do servidor em vez de mostrar na tela
        error_log("ERRO PHPMailer: " . $mail->ErrorInfo);
        return false;
    }
}
?>
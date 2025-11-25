<?php
require_once __DIR__ . '/app.php';

$auth = new Auth();
$auth->requireLogin();

$currentUser = $auth->getUser();
$pageModel   = new Page();

// id vem como string (UUID), não converte pra int
$pageId = isset($_GET['id']) ? trim($_GET['id']) : '';

// NÃO redireciona mais automaticamente, vamos mostrar mensagens na tela
$erro       = null;
$page       = null;
$iframeCode = '';

if ($pageId === '') {
    $erro = 'ID da página não informado na URL.';
} else {
    $page = $pageModel->getById($pageId);

    if (!$page) {
        $erro = 'Página não encontrada no banco de dados. ID: ' . htmlspecialchars($pageId);
    } else {
        // tenta várias chaves possíveis (depende de como a tabela foi criada)
        if (!empty($page['iframe_code'])) {
            $iframeCode = $page['iframe_code'];
        } elseif (!empty($page['iframe_url'])) {
            $iframeCode = $page['iframe_url'];
        } else {
            $erro = 'Esta página existe, mas não há código de iframe cadastrado (coluna iframe_code/iframe_url vazia).';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page ? htmlspecialchars($page['titulo']) . ' - BI Portal' : 'Página - BI Portal'; ?></title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            margin:0;
            padding:0;
            overflow:hidden;
            font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;
            background:#f4f6f8;
        }
        .fullscreen-layout {
            display:flex;
            flex-direction:column;
            height:100vh;
            width:100vw;
        }
        .view-topbar {
            background:linear-gradient(135deg,#1a202c 0%,#2d3748 100%);
            color:#fff;
            padding:14px 24px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            box-shadow:0 2px 8px rgba(0,0,0,0.15);
            z-index:100;
        }
        .view-topbar-left {
            display:flex;
            align-items:center;
            gap:16px;
        }
        .btn-back {
            background:rgba(255,255,255,0.1);
            color:#fff;
            border:1px solid rgba(255,255,255,0.2);
            padding:8px 16px;
            border-radius:8px;
            text-decoration:none;
            font-size:13px;
            font-weight:600;
            transition:all 0.2s;
            display:inline-flex;
            align-items:center;
            gap:6px;
        }
        .btn-back:hover {
            background:rgba(255,255,255,0.2);
            transform:translateY(-1px);
        }
        .view-topbar h1 {
            font-size:18px;
            font-weight:600;
            margin:0;
            color:#fff;
        }
        .page-badge {
            display:inline-block;
            padding:4px 12px;
            background:rgba(109,190,69,0.15);
            color:#6DBE45;
            border-radius:999px;
            font-size:11px;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:0.5px;
            margin-left:8px;
        }
        .view-topbar-right {
            display:flex;
            align-items:center;
            gap:16px;
        }
        .topbar-user-info {
            display:flex;
            align-items:center;
            gap:10px;
            padding:6px 14px;
            background:rgba(255,255,255,0.1);
            border-radius:999px;
        }
        .topbar-avatar {
            width:32px;
            height:32px;
            border-radius:50%;
            background:#6DBE45;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:600;
            font-size:14px;
        }
        .topbar-user-details {
            display:flex;
            flex-direction:column;
            align-items:flex-start;
        }
        .topbar-user-email {
            font-size:13px;
            font-weight:500;
            color:#fff;
            line-height:1.2;
        }
        .topbar-user-setor {
            font-size:11px;
            color:rgba(255,255,255,0.7);
            line-height:1.2;
        }
        .btn-logout-topbar {
            background:#e53e3e;
            color:#fff;
            border:none;
            padding:8px 16px;
            border-radius:8px;
            font-size:13px;
            font-weight:600;
            text-decoration:none;
            transition:all 0.2s;
            cursor:pointer;
            display:inline-block;
        }
        .btn-logout-topbar:hover {
            background:#c53030;
            transform:translateY(-1px);
            box-shadow:0 4px 10px rgba(229,62,62,0.3);
        }
        .iframe-container {
            flex:1;
            width:100%;
            position:relative;
            overflow:hidden;
            background:#000;
        }
        .iframe-container iframe {
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            border:none;
        }
        .error-panel {
            flex:1;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:24px;
        }
        .error-box {
            max-width:600px;
            background:#fff5f5;
            border-radius:12px;
            padding:20px 22px;
            border:1px solid #fed7d7;
            color:#742a2a;
            font-size:14px;
        }
        .error-box h2 {
            font-size:16px;
            margin-bottom:8px;
        }
        .error-box code {
            display:block;
            margin-top:6px;
            background:#fff;
            padding:6px 8px;
            border-radius:6px;
            border:1px dashed #fed7d7;
            font-size:12px;
        }
    </style>
</head>
<body>
<div class="fullscreen-layout">
    <header class="view-topbar">
        <div class="view-topbar-left">
            <a href="dashboard.php" class="btn-back">
                <span>←</span> Voltar
            </a>
            <div>
                <h1>
                    <?php echo $page ? htmlspecialchars($page['titulo']) : 'Página do BI'; ?>
                    <?php if ($page && !empty($page['setor_permitido'])): ?>
                        <span class="page-badge"><?php echo htmlspecialchars($page['setor_permitido']); ?></span>
                    <?php endif; ?>
                </h1>
            </div>
        </div>
        <div class="view-topbar-right">
            <div class="topbar-user-info">
                <div class="topbar-avatar">
                    <?php echo strtoupper(substr($currentUser['email'], 0, 1)); ?>
                </div>
                <div class="topbar-user-details">
                    <div class="topbar-user-email"><?php echo htmlspecialchars($currentUser['email']); ?></div>
                    <div class="topbar-user-setor"><?php echo htmlspecialchars($currentUser['setor'] ?? 'Usuário'); ?></div>
                </div>
            </div>
            <a href="logout.php" class="btn-logout-topbar">Sair</a>
        </div>
    </header>

    <?php if ($erro): ?>
        <div class="error-panel">
            <div class="error-box">
                <h2>Não foi possível carregar o dashboard</h2>
                <p><?php echo $erro; ?></p>
                <code>URL: <?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?></code>
            </div>
        </div>
    <?php else: ?>
        <div class="iframe-container">
            <?php
            // Importante: o iframe já vem como HTML da base
            echo $iframeCode;
            ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>

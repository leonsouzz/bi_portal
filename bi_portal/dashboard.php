<?php
require_once __DIR__ . '/app.php';

$auth = new Auth();
$auth->requireLogin();

$user      = $auth->getUser();
$pageModel = new Page();

// Páginas permitidas diretamente para o usuário (user_pages)
$pages = $pageModel->getByUser($user['id']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BI Portal</title>
    <link rel="icon" type="image/png" href="Vianense.png">
    <link rel="stylesheet" href="style.css?v=4">
</head>
<body class="app-body">
<div class="layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <img src="https://tess-cdn.pareto.io/assets/uploads/42104d3e-f350-4547-81c3-7700268184f3.png" alt="Vianense" class="logo-sidebar">
            <h2>BI Portal</h2>
        </div>
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="sidebar-link active">
                <span>📊</span> Dashboard
            </a>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="admin.php" class="sidebar-link">
                    <span>⚙️</span> Admin
                </a>
                <a href="admin-users.php" class="sidebar-link">
                    <span>👥</span> Usuários
                </a>
                <a href="admin-pages.php" class="sidebar-link">
                    <span>📄</span> Páginas
                </a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="avatar-circle"><?= strtoupper(substr($user['email'], 0, 1)) ?></div>
                <div>
                    <div class="sidebar-user-email"><?= htmlspecialchars($user['email']) ?></div>
                    <div class="sidebar-user-role"><?= htmlspecialchars($user['setor']) ?></div>
                </div>
            </div>
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1>Bem-vindo(a), <?= htmlspecialchars(explode('@', $user['email'])[0]) ?>!</h1>
                <p>Dashboards disponíveis para <?= htmlspecialchars($user['setor']) ?></p>
            </div>
        </header>

        <?php if (empty($pages)): ?>
            <section class="cards-row">
                <div class="empty-state">
                    <h3>📊 Nenhum dashboard disponível</h3>
                    <p>Entre em contato com o administrador para liberar acesso.</p>
                </div>
            </section>
        <?php else: ?>
            <section class="cards-row">
                <?php foreach ($pages as $page): ?>
                    <a href="view-page.php?id=<?= htmlspecialchars($page['id']) ?>" class="page-card">
                        <div class="page-card-icon">📊</div>
                        <h3><?= htmlspecialchars($page['titulo']) ?></h3>
                        <p>Clique para visualizar</p>
                    </a>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</div>
</body>
</html>

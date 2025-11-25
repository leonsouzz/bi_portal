<?php
require_once __DIR__ . '/app.php';

$auth = new Auth();
$auth->requireAdmin();

$currentUser = $auth->getUser();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - BI Portal</title>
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
            <a href="dashboard.php" class="sidebar-link">
                <span>📊</span> Dashboard
            </a>
            <a href="admin.php" class="sidebar-link active">
                <span>⚙️</span> Admin
            </a>
            <a href="admin-users.php" class="sidebar-link">
                <span>👥</span> Usuários
            </a>
            <a href="admin-pages.php" class="sidebar-link">
                <span>📄</span> Páginas
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="avatar-circle"><?= strtoupper(substr($currentUser['email'], 0, 1)) ?></div>
                <div>
                    <div class="sidebar-user-email"><?= htmlspecialchars($currentUser['email']) ?></div>
                    <div class="sidebar-user-role">Administrador</div>
                </div>
            </div>
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1>Painel Administrativo</h1>
                <p>Gerencie usuários e páginas do BI Portal</p>
            </div>
        </header>

        <section class="cards-row">
            <a href="admin-users.php" class="admin-card">
                <div class="admin-card-icon">👥</div>
                <h3>Gerenciar Usuários</h3>
                <p>Criar, editar e visualizar usuários do sistema.</p>
            </a>

            <a href="admin-pages.php" class="admin-card">
                <div class="admin-card-icon">📄</div>
                <h3>Gerenciar Páginas</h3>
                <p>Configurar os dashboards disponíveis para os usuários.</p>
            </a>

            <a href="dashboard.php" class="admin-card">
                <div class="admin-card-icon">👁️</div>
                <h3>Ver como Usuário</h3>
                <p>Visualizar o portal com perfil de usuário.</p>
            </a>
        </section>
    </main>
</div>
</body>
</html>

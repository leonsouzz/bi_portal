<?php
require_once __DIR__ . '/app.php';

$auth = new Auth();
$auth->requireAdmin();

$currentUser = $auth->getUser();
$userModel   = new User();

$successMessage = null;
$errorMessage   = null;

// Trata o POST (novo cadastro de usuário)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $setor    = trim($_POST['setor'] ?? '');
    $role     = trim($_POST['role'] ?? 'user');

    $result = $userModel->create($email, $password, $setor, $role);

    if ($result['success']) {
        $successMessage = $result['message'] ?? 'Usuário criado com sucesso.';
    } else {
        $errorMessage = $result['message'] ?? 'Erro ao criar usuário.';
    }
}

// Recarrega lista de usuários
$users = $userModel->getAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários - BI Portal</title>
    <link rel="icon" type="image/png" href="Vianense.png">
    <link rel="stylesheet" href="style.css?v=8">
    <style>
        .topbar-with-action {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .topbar-with-action .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-toggle-form {
            background: #6DBE45;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
            transition: background 0.2s, transform 0.1s, box-shadow 0.2s;
        }
        .btn-toggle-form:hover {
            background: #58a339;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(0,0,0,0.18);
        }

        .modern-form-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px 28px 24px 28px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.06);
            width: 100%;
            max-width: 960px;
            margin: 0 auto 24px auto;
        }
        .modern-form-card h3 {
            font-size: 20px;
            font-weight: 600;
            color: #1a202c;
            margin: 0 0 4px 0;
        }
        .modern-form-card p {
            font-size: 13px;
            color: #718096;
            margin: 0 0 20px 0;
        }
        .modern-form-group {
            margin-bottom: 16px;
        }
        .modern-form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #2d3748;
            margin-bottom: 6px;
        }
        .modern-form-group input,
        .modern-form-group select {
            width: 100%;
            padding: 10px 14px;
            font-size: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: inherit;
            transition: all 0.2s;
        }
        .modern-form-group input:focus,
        .modern-form-group select:focus {
            outline: none;
            border-color: #6DBE45;
            box-shadow: 0 0 0 3px rgba(109,190,69,0.18);
        }
        .btn-modern-primary {
            background: #6DBE45;
            color: #fff;
            padding: 11px 24px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s, box-shadow 0.2s;
            margin-top: 4px;
        }
        .btn-modern-primary:hover {
            background: #58a339;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(0,0,0,0.18);
        }
        .alert-modern {
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 13px;
            font-weight: 500;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .modern-table-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px 28px 24px 28px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.06);
            width: 100%;
            max-width: 960px;
            margin: 0 auto 24px auto;
        }
        .modern-table-card h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1a202c;
            margin: 0 0 16px 0;
        }
        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .modern-table thead th {
            background: #f7fafc;
            padding: 10px 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #4a5568;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 2px solid #e2e8f0;
        }
        .modern-table thead th:first-child {
            border-top-left-radius: 10px;
        }
        .modern-table thead th:last-child {
            border-top-right-radius: 10px;
        }
        .modern-table tbody td {
            padding: 12px;
            font-size: 13px;
            color: #2d3748;
            border-bottom: 1px solid #f1f5f9;
        }
        .modern-table tbody tr:hover {
            background: #f7fafc;
        }
        .modern-table tbody tr:last-child td {
            border-bottom: none;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
        }
        .badge-admin {
            background: #e0ffe5;
            color: #046b3b;
        }
        .badge-user {
            background: #e6f0ff;
            color: #27408b;
        }
    </style>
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
            <a href="admin.php" class="sidebar-link">
                <span>⚙️</span> Admin
            </a>
            <a href="admin-users.php" class="sidebar-link active">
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
                    <div class="sidebar-user-role"><?= htmlspecialchars($currentUser['setor'] ?? 'Admin') ?></div>
                </div>
            </div>
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </aside>

    <main class="main">
        <header class="topbar topbar-with-action">
            <div>
                <h1>Usuários</h1>
                <p>Cadastre e gerencie quem tem acesso ao BI Portal</p>
            </div>
            <div class="topbar-actions">
                <button type="button" id="toggleUserForm" class="btn-toggle-form">
                    ➕ Cadastrar usuário
                </button>
            </div>
        </header>

        <section class="cards-row" id="userFormSection" style="display: none;">
            <div class="modern-form-card">
                <h3>Cadastrar novo usuário</h3>
                <p>Preencha os dados abaixo para criar um novo acesso.</p>

                <?php if ($successMessage): ?>
                    <div class="alert-modern alert-success">
                        <?= htmlspecialchars($successMessage) ?>
                    </div>
                <?php endif; ?>

                <?php if ($errorMessage): ?>
                    <div class="alert-modern alert-error">
                        <?= htmlspecialchars($errorMessage) ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="modern-form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" placeholder="usuario@empresa.com.br" required>
                    </div>

                    <div class="modern-form-group">
                        <label for="password">Senha inicial</label>
                        <input type="password" id="password" name="password" placeholder="Mínimo 6 caracteres" minlength="6" required>
                    </div>

                    <div class="modern-form-group">
                        <label for="setor">Setor</label>
                        <input type="text" id="setor" name="setor" placeholder="Ex.: Financeiro, Comercial" required>
                    </div>

                    <div class="modern-form-group">
                        <label for="role">Perfil de acesso</label>
                        <select id="role" name="role">
                            <option value="user">Usuário</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-modern-primary">Criar usuário</button>
                </form>
            </div>
        </section>

        <section class="list-row">
            <div class="modern-table-card">
                <h3>Usuários cadastrados</h3>
                <table class="modern-table">
                    <thead>
                    <tr>
                        <th>Email</th>
                        <th>Setor</th>
                        <th>Perfil</th>
                        <th>Criado em</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding:32px; color:#a0aec0;">
                                Nenhum usuário cadastrado ainda.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= htmlspecialchars($u['setor'] ?? '-') ?></td>
                                <td>
                                    <?php
                                    $role = $u['role'] ?? 'user';
                                    $roleClass = $role === 'admin' ? 'badge-admin' : 'badge-user';
                                    $roleText  = $role === 'admin' ? 'Administrador' : 'Usuário';
                                    ?>
                                    <span class="badge <?= $roleClass ?>"><?= $roleText ?></span>
                                </td>
                                <td><?= !empty($u['created_at']) ? date('d/m/Y H:i', strtotime($u['created_at'])) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggleUserForm');
    const formSection = document.getElementById('userFormSection');

    if (!toggleBtn || !formSection) return;

    toggleBtn.addEventListener('click', function () {
        const isHidden = formSection.style.display === 'none' || formSection.style.display === '';
        formSection.style.display = isHidden ? 'block' : 'none';
        toggleBtn.textContent = isHidden ? 'Fechar cadastro' : '➕ Cadastrar usuário';
    });

    <?php if ($successMessage || $errorMessage): ?>
    // Se teve retorno de POST, já deixa o formulário aberto
    formSection.style.display = 'block';
    toggleBtn.textContent = 'Fechar cadastro';
    <?php endif; ?>
});
</script>
</body>
</html>

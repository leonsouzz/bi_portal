<?php
require_once __DIR__ . '/app.php';

$auth = new Auth();
$auth->requireAdmin();

$currentUser = $auth->getUser();
$pageModel   = new Page();

$successMessage = null;
$errorMessage   = null;

// Trata o POST (novo cadastro de página)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo          = trim($_POST['titulo'] ?? '');
    $iframe_code     = trim($_POST['iframe_code'] ?? '');
    $setor_permitido = trim($_POST['setor_permitido'] ?? '');

    $result = $pageModel->create($titulo, $iframe_code, $setor_permitido);

    if ($result['success']) {
        $successMessage = $result['message'] ?? 'Página criada com sucesso.';
    } else {
        $errorMessage = $result['message'] ?? 'Erro ao criar página.';
    }
}

// Recarrega lista de páginas
$pages = $pageModel->getAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Páginas - BI Portal</title>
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
        .modern-form-group textarea {
            width: 100%;
            padding: 10px 14px;
            font-size: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: inherit;
            transition: all 0.2s;
        }
        .modern-form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        .modern-form-group input:focus,
        .modern-form-group textarea:focus {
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
        .btn-view-modern {
            display: inline-block;
            padding: 7px 14px;
            background: #1a202c;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            transition: background 0.2s, transform 0.1s, box-shadow 0.2s;
        }
        .btn-view-modern:hover {
            background: #2d3748;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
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
            <a href="admin-users.php" class="sidebar-link">
                <span>👥</span> Usuários
            </a>
            <a href="admin-pages.php" class="sidebar-link active">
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
                <h1>Páginas</h1>
                <p>Cadastre e gerencie os dashboards disponíveis no portal</p>
            </div>
            <div class="topbar-actions">
                <button type="button" id="togglePageForm" class="btn-toggle-form">
                    ➕ Cadastrar página
                </button>
            </div>
        </header>

        <section class="cards-row" id="pageFormSection" style="display: none;">
            <div class="modern-form-card">
                <h3>Cadastrar nova página</h3>
                <p>Adicione aqui o embed do Power BI (ou outra fonte) que será exibido no portal.</p>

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
                        <label for="titulo">Título da página</label>
                        <input type="text" id="titulo" name="titulo" placeholder="Ex.: Dashboard Financeiro" required>
                    </div>

                    <div class="modern-form-group">
                        <label for="setor_permitido">Setor (informativo)</label>
                        <input type="text" id="setor_permitido" name="setor_permitido" placeholder="Ex.: Financeiro, Comercial">
                    </div>

                    <div class="modern-form-group">
                        <label for="iframe_code">Código do iframe</label>
                        <textarea id="iframe_code" name="iframe_code" placeholder="Cole aqui o código embed do Power BI ou similar..." required></textarea>
                    </div>

                    <button type="submit" class="btn-modern-primary">Salvar página</button>
                </form>
            </div>
        </section>

        <section class="list-row">
            <div class="modern-table-card">
                <h3>Páginas cadastradas</h3>
                <table class="modern-table">
                    <thead>
                    <tr>
                        <th>Título</th>
                        <th>Setor</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($pages)): ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding:32px; color:#a0aec0;">
                                Nenhuma página cadastrada ainda.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pages as $p): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($p['titulo']) ?></strong></td>
                                <td><?= htmlspecialchars($p['setor_permitido'] ?? '-') ?></td>
                                <td><?= !empty($p['created_at']) ? date('d/m/Y H:i', strtotime($p['created_at'])) : '-' ?></td>
                                <td>
                                    <a href="view-page.php?id=<?= htmlspecialchars($p['id']) ?>" class="btn-view-modern">
                                        Visualizar
                                    </a>
                                </td>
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
    const toggleBtn = document.getElementById('togglePageForm');
    const formSection = document.getElementById('pageFormSection');

    if (!toggleBtn || !formSection) return;

    toggleBtn.addEventListener('click', function () {
        const isHidden = formSection.style.display === 'none' || formSection.style.display === '';
        formSection.style.display = isHidden ? 'block' : 'none';
        toggleBtn.textContent = isHidden ? 'Fechar cadastro' : '➕ Cadastrar página';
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

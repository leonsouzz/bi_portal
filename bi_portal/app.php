<?php
require_once __DIR__ . '/config/config.php';

class Auth {
    private SupabaseClient $supabase;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->supabase = new SupabaseClient();
    }

    public function login(string $email, string $password): array {
        // Autentica no Supabase Auth
        $authResult = $this->supabase->signIn($email, $password);

        if ($authResult['code'] !== 200) {
            return ['success' => false, 'message' => 'Email ou senha inválidos'];
        }

        // Busca dados complementares na tabela users
        $userResult = $this->supabase->request(
            'GET',
            'users?email=eq.' . urlencode($email) . '&select=*'
        );

        if (empty($userResult['data'])) {
            return ['success' => false, 'message' => 'Usuário não encontrado na tabela users'];
        }

        $user = $userResult['data'][0];

        // Guarda na sessão
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_setor'] = $user['setor'] ?? '';
        $_SESSION['user_role']  = $user['role']  ?? 'user';
        $_SESSION['token']      = $authResult['data']['access_token'] ?? null;

        session_regenerate_id(true);

        return ['success' => true, 'user' => $user];
    }

    public function isLoggedIn(): bool {
        return isset($_SESSION['user_id']) && !empty($_SESSION['token']);
    }

    public function isAdmin(): bool {
        return $this->isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'admin';
    }

    public function getUser(): ?array {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return [
            'id'    => $_SESSION['user_id'],
            'email' => $_SESSION['user_email'],
            'setor' => $_SESSION['user_setor'],
            'role'  => $_SESSION['user_role'],
        ];
    }

    public function logout(): void {
        session_destroy();
        header('Location: login.php');
        exit;
    }

    public function requireLogin(): void {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    public function requireAdmin(): void {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            header('Location: dashboard.php');
            exit;
        }
    }
}

class User {
    private SupabaseClient $supabase;

    public function __construct() {
        $this->supabase = new SupabaseClient();
    }

    public function getAll(): array {
        $result = $this->supabase->request(
            'GET',
            'users?select=*&order=created_at.desc'
        );
        return $result['data'] ?? [];
    }

    public function getById(string $id): ?array {
        $id = $this->sanitize($id);
        $result = $this->supabase->request(
            'GET',
            "users?id=eq.$id&select=*"
        );
        return $result['data'][0] ?? null;
    }

    public function create(string $email, string $password, string $setor, string $role = 'user'): array {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Email inválido'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Senha deve ter no mínimo 6 caracteres'];
        }

        // Cria no Auth
        $authResult = $this->supabase->createUser($email, $password);
        if (!in_array($authResult['code'], [200, 201], true)) {
            return ['success' => false, 'message' => 'Erro ao criar usuário no Auth'];
        }

        // Insere na tabela users
        $data = [
            'email' => $this->sanitize($email),
            'setor' => $this->sanitize($setor),
            'role'  => $this->sanitize($role),
        ];

        $result = $this->supabase->request('POST', 'users', $data);

        if ($result['code'] === 201) {
            return ['success' => true, 'message' => 'Usuário criado com sucesso'];
        }

        return ['success' => false, 'message' => 'Erro ao salvar usuário na tabela'];
    }

    public function update(string $id, string $email, string $setor, string $role): array {
        $id = $this->sanitize($id);

        $data = [
            'email' => $this->sanitize($email),
            'setor' => $this->sanitize($setor),
            'role'  => $this->sanitize($role),
        ];

        $result = $this->supabase->request(
            'PATCH',
            "users?id=eq.$id",
            $data
        );

        if ($result['code'] === 200) {
            return ['success' => true, 'message' => 'Usuário atualizado com sucesso'];
        }

        return ['success' => false, 'message' => 'Erro ao atualizar usuário'];
    }

    public function delete(string $id): array {
        $id = $this->sanitize($id);
        $result = $this->supabase->request(
            'DELETE',
            "users?id=eq.$id"
        );

        if (in_array($result['code'], [200, 204], true)) {
            return ['success' => true, 'message' => 'Usuário deletado com sucesso'];
        }

        return ['success' => false, 'message' => 'Erro ao deletar usuário'];
    }

    private function sanitize(string $value): string {
        return htmlspecialchars(trim(strip_tags($value)), ENT_QUOTES, 'UTF-8');
    }
}

class Page {
    private SupabaseClient $supabase;

    public function __construct() {
        $this->supabase = new SupabaseClient();
    }

    public function getAll(): array {
        $result = $this->supabase->request(
            'GET',
            'pages?select=*&order=created_at.desc'
        );
        return $result['data'] ?? [];
    }

    public function getBySetor(string $setor): array {
        $setor = $this->sanitize($setor);
        $result = $this->supabase->request(
            'GET',
            "pages?setor_permitido=eq.$setor&select=*&order=created_at.desc"
        );
        return $result['data'] ?? [];
    }

    /**
     * NOVO: Busca páginas permitidas para um usuário específico
     * via tabela user_pages
     */
    public function getByUser(string $userId): array {
        $userId = $this->sanitize($userId);

        // 1) Busca as permissões do usuário na tabela user_pages
        $permResult = $this->supabase->request(
            'GET',
            'user_pages?user_id=eq.' . $userId . '&select=page_id'
        );

        if (empty($permResult['data'])) {
            return [];
        }

        $pageIds = array_column($permResult['data'], 'page_id');

        // 2) Monta lista para operador IN do PostgREST: in.("id1","id2",...)
        $quoted = array_map(fn($id) => '"' . $id . '"', $pageIds);
        $inList = '(' . implode(',', $quoted) . ')';

        // 3) Busca as páginas cujo ID está na lista
        $pagesResult = $this->supabase->request(
            'GET',
            'pages?id=in.' . $inList . '&select=*&order=created_at.desc'
        );

        return $pagesResult['data'] ?? [];
    }

    public function getById(string $id): ?array {
        $id = $this->sanitize($id);
        $result = $this->supabase->request(
            'GET',
            "pages?id=eq.$id&select=*"
        );
        return $result['data'][0] ?? null;
    }

    public function create(string $titulo, string $iframe_code, string $setor_permitido): array {
        if (empty($titulo) || empty($iframe_code) || empty($setor_permitido)) {
            return ['success' => false, 'message' => 'Todos os campos são obrigatórios'];
        }

        $data = [
            'titulo'          => $this->sanitize($titulo),
            'iframe_code'     => $iframe_code,
            'setor_permitido' => $this->sanitize($setor_permitido),
        ];

        $result = $this->supabase->request('POST', 'pages', $data);

        if ($result['code'] === 201) {
            return ['success' => true, 'message' => 'Página criada com sucesso'];
        }

        return ['success' => false, 'message' => 'Erro ao criar página'];
    }

    public function update(string $id, string $titulo, string $iframe_code, string $setor_permitido): array {
        $id = $this->sanitize($id);

        $data = [
            'titulo'          => $this->sanitize($titulo),
            'iframe_code'     => $iframe_code,
            'setor_permitido' => $this->sanitize($setor_permitido),
        ];

        $result = $this->supabase->request(
            'PATCH',
            "pages?id=eq.$id",
            $data
        );

        if ($result['code'] === 200) {
            return ['success' => true, 'message' => 'Página atualizada com sucesso'];
        }

        return ['success' => false, 'message' => 'Erro ao atualizar página'];
    }

    public function delete(string $id): array {
        $id = $this->sanitize($id);
        $result = $this->supabase->request(
            'DELETE',
            "pages?id=eq.$id"
        );

        if (in_array($result['code'], [200, 204], true)) {
            return ['success' => true, 'message' => 'Página deletada com sucesso'];
        }

        return ['success' => false, 'message' => 'Erro ao deletar página'];
    }

    private function sanitize(string $value): string {
        return htmlspecialchars(trim(strip_tags($value)), ENT_QUOTES, 'UTF-8');
    }
}

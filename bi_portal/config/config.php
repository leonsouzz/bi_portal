<?php
// ========================================
// CONFIGURAÇÃO DO SUPABASE
// ========================================
// Substitua pelos dados do seu projeto Supabase
define('SUPABASE_URL', 'https://mqkmjsfygczjkyuqmusk.supabase.co');
define('SUPABASE_ANON_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1xa21qc2Z5Z2N6amt5dXFtdXNrIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM0MzQ0MDEsImV4cCI6MjA3OTAxMDQwMX0.hLRcVTyudPWl-BZdQY9f825w5Vaa7ElsLY-TFq2ud9s');
define('SUPABASE_SERVICE_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1xa21qc2Z5Z2N6amt5dXFtdXNrIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc2MzQzNDQwMSwiZXhwIjoyMDc5MDEwNDAxfQ.6yejWD4hdya1YtYYXMkhBdC8uiyGFZLQxj2dVw8UHr0'); // use apenas no backend

class SupabaseClient {
    private string $url;
    private string $serviceKey;
    private string $anonKey;

    public function __construct() {
        $this->url        = SUPABASE_URL;
        $this->serviceKey = SUPABASE_SERVICE_KEY;
        $this->anonKey    = SUPABASE_ANON_KEY;
    }

    /**
     * Requisição REST para as tabelas do Supabase (users, pages, etc.)
     */
    public function request(string $method, string $endpoint, ?array $data = null): array {
        $ch = curl_init();

        // Desabilita verificação SSL (APENAS PARA TESTES LOCAIS)
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        $headers = [
            'apikey: ' . $this->serviceKey,
            'Authorization: Bearer ' . $this->serviceKey,
            'Content-Type: application/json',
            'Prefer: return=representation'
        ];

        curl_setopt($ch, CURLOPT_URL, $this->url . '/rest/v1/' . $endpoint);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);

        curl_close($ch);

        return [
            'code'  => $httpCode,
            'data'  => json_decode($response ?? '', true),
            'error' => $error
        ];
    }

    /**
     * Login de usuário (usa ANON KEY)
     */
    public function signIn(string $email, string $password): array {
        $ch = curl_init();

        // Desabilita verificação SSL (APENAS PARA TESTES LOCAIS)
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        $data = [
            'email'    => $email,
            'password' => $password
        ];

        $headers = [
            'apikey: ' . $this->anonKey,
            'Content-Type: application/json'
        ];

        curl_setopt($ch, CURLOPT_URL, $this->url . '/auth/v1/token?grant_type=password');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);

        curl_close($ch);

        return [
            'code'  => $httpCode,
            'data'  => json_decode($response ?? '', true),
            'error' => $error
        ];
    }

    /**
     * Criar usuário no Supabase Auth (Admin API)
     */
    public function createUser(string $email, string $password): array {
        $ch = curl_init();

        // Desabilita verificação SSL (APENAS PARA TESTES LOCAIS)
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        $data = [
            'email'         => $email,
            'password'      => $password,
            'email_confirm' => true
        ];

        $headers = [
            'apikey: ' . $this->serviceKey,
            'Authorization: Bearer ' . $this->serviceKey,
            'Content-Type: application/json'
        ];

        curl_setopt($ch, CURLOPT_URL, $this->url . '/auth/v1/admin/users');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);

        curl_close($ch);

        return [
            'code'  => $httpCode,
            'data'  => json_decode($response ?? '', true),
            'error' => $error
        ];
    }
}

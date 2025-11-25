<?php
require_once __DIR__ . '/config/config.php';

echo "<pre>";

echo "Teste simples de conexão com Supabase (health)...\n\n";

$client = new SupabaseClient();

$ch = curl_init();

$headers = [
    'apikey: ' . SUPABASE_ANON_KEY,
];

curl_setopt($ch, CURLOPT_URL, SUPABASE_URL . '/auth/v1/health');
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$error    = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "HTTP CODE: $httpCode\n";
echo "cURL ERROR: $error\n";
echo "RESPONSE RAW:\n";
var_dump($response);

echo "\n\nTeste usando a classe (signIn fake)...\n\n";

$result = $client->signIn('teste@teste.com', '123456');
var_dump($result);

echo "</pre>";

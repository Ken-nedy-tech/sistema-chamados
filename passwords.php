<?php
// Executar somente contra o banco descartável inicializado com DEMO_PASSWORD.
require dirname(__DIR__) . '/src/database.php';
$password = getenv('DEMO_PASSWORD');
if (!$password) { fwrite(STDERR, "Defina DEMO_PASSWORD.\n"); exit(1); }
$rows = db()->query('SELECT password_hash FROM users')->fetchAll();
if (count($rows) < 3) { fwrite(STDERR, "Seed incompleto.\n"); exit(1); }
foreach ($rows as $row) {
    if ($row['password_hash'] === $password || !password_verify($password, $row['password_hash'])) {
        fwrite(STDERR, "Falha na verificação de hash.\n"); exit(1);
    }
}
echo "PASS | Senhas armazenadas como hashes válidos.\n";

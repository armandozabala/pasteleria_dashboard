<?php
/**
 * Sincronización de Base de Datos por URL (protegida con token en .env)
 *
 * Uso:
 *   https://tu-dominio.com/sync_db.php?token=TU_TOKEN&modo=recursos
 *   https://tu-dominio.com/sync_db.php?token=TU_TOKEN&modo=full
 *   https://tu-dominio.com/sync_db.php?token=TU_TOKEN&modo=migrate
 */

$base = dirname(__DIR__);

// Leer variables desde .env
$env = [];
$envFile = "$base/.env";
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        $env[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
    }
}

$expectedToken = $env['SYNC_DB_TOKEN'] ?? '';
$providedToken = $_GET['token'] ?? '';

if ($expectedToken === '' || !hash_equals($expectedToken, $providedToken)) {
    http_response_code(403);
    die('<h3 style="font-family:sans-serif;color:#dc2626;">403 - Token inválido o no configurado (SYNC_DB_TOKEN en .env).</h3>');
}

$modo = $_GET['modo'] ?? 'recursos';
$files = [
    'recursos' => "$base/database/sync/recursos_latest.sql",
    'full'     => "$base/database/sync/pasteleriabur_latest.sql",
    'migrate'  => "$base/database/migraciones_pendientes.sql",
];

if (!isset($files[$modo])) {
    http_response_code(400);
    die('<h3 style="font-family:sans-serif;color:#dc2626;">Modo inválido. Usa: recursos, full o migrate.</h3>');
}

$sqlPath = $files[$modo];
if (!file_exists($sqlPath)) {
    http_response_code(404);
    die('<h3 style="font-family:sans-serif;color:#dc2626;">Archivo SQL no encontrado: ' . htmlspecialchars($sqlPath) . '</h3>');
}

$host = $env['DB_HOST'] ?? '127.0.0.1';
$port = $env['DB_PORT'] ?? '3306';
$db   = $env['DB_DATABASE'] ?? '';
$user = $env['DB_USERNAME'] ?? 'root';
$pass = $env['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0;');

    $sql = file_get_contents($sqlPath);
    $executed = 0;
    $buffer = '';

    foreach (preg_split("/\r\n|\n|\r/", $sql) as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '/*') || str_starts_with($trimmed, 'LOCK TABLES') || str_starts_with($trimmed, 'UNLOCK TABLES')) {
            continue;
        }
        $buffer .= $line . "\n";
        if (str_ends_with($trimmed, ';')) {
            $pdo->exec($buffer);
            $buffer = '';
            $executed++;
        }
    }

    if (trim($buffer) !== '') {
        $pdo->exec($buffer);
        $executed++;
    }

    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1;');

    // Limpiar vistas compiladas
    $viewsCleared = 0;
    foreach (glob("$base/storage/framework/views/*.php") ?: [] as $viewFile) {
        if (is_file($viewFile) && unlink($viewFile)) {
            $viewsCleared++;
        }
    }

    echo '<div style="font-family:sans-serif;max-width:700px;margin:2rem auto;padding:1.5rem;border:1px solid #e9d5ff;border-radius:12px;background:#faf5ff;">';
    echo '<h2 style="color:#581c87;margin-top:0;">Sincronización completada</h2>';
    echo '<p><strong>Modo:</strong> ' . htmlspecialchars($modo) . '</p>';
    echo '<p><strong>Base de datos:</strong> ' . htmlspecialchars($db) . '</p>';
    echo '<p><strong>Sentencias ejecutadas:</strong> ' . $executed . '</p>';
    echo '<p><strong>Vistas limpiadas:</strong> ' . $viewsCleared . '</p>';
    echo '<p style="margin-top:1.5rem;"><a href="/" style="color:#7c3aed;font-weight:bold;">Ir a la aplicación →</a></p>';
    echo '</div>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h3 style="font-family:sans-serif;color:#dc2626;">Error al sincronizar BD:</h3>';
    echo '<pre style="background:#fef2f2;padding:1rem;border-radius:8px;">' . htmlspecialchars($e->getMessage()) . '</pre>';
}

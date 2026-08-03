<?php
/**
 * Archivo de diagnóstico - ELIMINAR después de usar
 * Acceder a: https://tudominio.com/diagnostico.php
 */

// ─── PROTECCIÓN CON CLAVE ────────────────────────────────────────────────────
define('DIAG_PASSWORD', 'pasteleria2024');

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === DIAG_PASSWORD) {
        $_SESSION['diag_auth'] = true;
    } else {
        $authError = 'Clave incorrecta.';
    }
}

if (!isset($_SESSION['diag_auth'])) { ?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Diagnóstico - Acceso</title>
<style>
  body { font-family: sans-serif; background: #f5f0ff; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
  .box { background: white; border-radius: 16px; padding: 2rem 2.5rem; box-shadow: 0 4px 24px #9333ea22; width: 320px; }
  h2 { color: #7c3aed; margin: 0 0 1.5rem; }
  input[type=password] { width: 100%; padding: .6rem 1rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem; box-sizing: border-box; }
  button { width: 100%; margin-top: 1rem; padding: .7rem; background: #7c3aed; color: white; border: none; border-radius: 8px; font-size: 1rem; cursor: pointer; }
  .err { color: #dc2626; font-size: .85rem; margin-top: .5rem; }
</style>
</head>
<body>
<div class="box">
  <h2>🔒 Diagnóstico</h2>
  <form method="POST">
    <input type="password" name="password" placeholder="Clave de acceso" autofocus>
    <?php if (isset($authError)) echo "<p class='err'>$authError</p>"; ?>
    <button type="submit">Ingresar</button>
  </form>
</div>
</body></html>
<?php exit; }

// ─── BOOTSTRAP LARAVEL ───────────────────────────────────────────────────────
define('LARAVEL_START', microtime(true));

$basePath = dirname(__DIR__);

if (!file_exists("$basePath/vendor/autoload.php")) {
    die('<p style="color:red;font-family:sans-serif">❌ vendor/autoload.php no encontrado. Sube la carpeta vendor.</p>');
}

require "$basePath/vendor/autoload.php";

$app = require_once "$basePath/bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// ─── ACCIONES POST ───────────────────────────────────────────────────────────
$output = '';
$outputType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    ob_start();

    if (isset($_POST['migrate'])) {
        $exitCode = Artisan::call('migrate', ['--force' => true]);
        $output = Artisan::output();
        $outputType = $exitCode === 0 ? 'success' : 'error';
    }

    if (isset($_POST['migrate_fresh'])) {
        $exitCode = Artisan::call('migrate:fresh', ['--force' => true, '--seed' => false]);
        $output = Artisan::output();
        $outputType = $exitCode === 0 ? 'success' : 'error';
    }

    if (isset($_POST['migrate_status'])) {
        Artisan::call('migrate:status');
        $output = Artisan::output();
        $outputType = 'info';
    }

    if (isset($_POST['cache_clear'])) {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
        Artisan::call('route:clear');
        $output = "✅ Cache de configuración, vistas y rutas limpiado.";
        $outputType = 'success';
    }

    if (isset($_POST['storage_link'])) {
        try {
            Artisan::call('storage:link');
            $output = Artisan::output();
            $outputType = 'success';
        } catch (Exception $e) {
            $output = $e->getMessage();
            $outputType = 'error';
        }
    }

    if (isset($_POST['fix_storage'])) {
        $dirs = [
            "$basePath/storage/logs",
            "$basePath/storage/framework/cache",
            "$basePath/storage/framework/cache/data",
            "$basePath/storage/framework/sessions",
            "$basePath/storage/framework/views",
            "$basePath/storage/app",
            "$basePath/storage/app/public",
            "$basePath/bootstrap/cache",
        ];
        $lines = [];
        foreach ($dirs as $dir) {
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
                $lines[] = "✅ Creado: $dir";
            } else {
                chmod($dir, 0775);
                $lines[] = "🔧 Permisos OK: $dir";
            }
        }
        $output = implode("\n", $lines);
        $outputType = 'success';
    }

    if (isset($_POST['logout'])) {
        session_destroy();
        header('Location: diagnostico.php');
        exit;
    }

    ob_end_clean();
}

// ─── RECOLECTAR INFO ─────────────────────────────────────────────────────────
// DB
$dbStatus = '';
$dbError  = '';
try {
    DB::connection()->getPdo();
    $dbStatus = 'Conectado ✅';
    $dbName   = DB::connection()->getDatabaseName();
} catch (Exception $e) {
    $dbStatus = 'Error ❌';
    $dbError  = $e->getMessage();
    $dbName   = '—';
}

// Migraciones pendientes
$pendingMigrations = 0;
try {
    Artisan::call('migrate:status');
    $migrateOut = Artisan::output();
    $pendingMigrations = substr_count($migrateOut, 'No') + substr_count($migrateOut, 'Pending');
} catch (Exception $e) {}

// Permisos
function checkDir(string $path): string {
    if (!is_dir($path)) return '❌ No existe';
    if (!is_writable($path)) return '⚠️ Sin escritura';
    return '✅ OK';
}

$storagePath = $basePath . '/storage';
$dirs = [
    'storage/app'            => checkDir("$storagePath/app"),
    'storage/app/public'     => checkDir("$storagePath/app/public"),
    'storage/framework/cache'=> checkDir("$storagePath/framework/cache"),
    'storage/framework/sessions'=> checkDir("$storagePath/framework/sessions"),
    'storage/framework/views'=> checkDir("$storagePath/framework/views"),
    'storage/logs'           => checkDir("$storagePath/logs"),
    'bootstrap/cache'        => checkDir("$basePath/bootstrap/cache"),
];

// PHP extensions
$extensions = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'bcmath', 'fileinfo', 'gd'];

// .env
$envExists = file_exists("$basePath/.env");
$appKey    = config('app.key');
$appEnv    = config('app.env');
$appDebug  = config('app.debug') ? 'true ⚠️' : 'false ✅';
$appUrl    = config('app.url');

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Diagnóstico - Pastelería</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f5f0ff; color: #1f2937; }
  .topbar { background: #7c3aed; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
  .topbar h1 { font-size: 1.25rem; }
  .topbar form button { background: rgba(255,255,255,.2); border: 1px solid rgba(255,255,255,.4); color: white; padding: .4rem 1rem; border-radius: 8px; cursor: pointer; font-size: .85rem; }
  .container { max-width: 960px; margin: 2rem auto; padding: 0 1rem; display: grid; gap: 1.5rem; }
  .card { background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 2px 12px #9333ea11; }
  .card h2 { font-size: 1rem; font-weight: 700; color: #7c3aed; margin-bottom: 1rem; display: flex; align-items: center; gap: .5rem; }
  table { width: 100%; border-collapse: collapse; font-size: .9rem; }
  td, th { padding: .5rem .75rem; text-align: left; border-bottom: 1px solid #f3f4f6; }
  th { color: #6b7280; font-weight: 600; font-size: .8rem; text-transform: uppercase; }
  .badge { display: inline-block; padding: .2rem .6rem; border-radius: 6px; font-size: .8rem; font-weight: 600; }
  .ok    { background: #dcfce7; color: #166534; }
  .warn  { background: #fef9c3; color: #854d0e; }
  .fail  { background: #fee2e2; color: #991b1b; }
  .actions { display: flex; flex-wrap: wrap; gap: .75rem; }
  .btn { padding: .6rem 1.2rem; border-radius: 10px; border: none; cursor: pointer; font-size: .9rem; font-weight: 600; transition: opacity .2s; }
  .btn:hover { opacity: .85; }
  .btn-primary   { background: #7c3aed; color: white; }
  .btn-danger    { background: #dc2626; color: white; }
  .btn-secondary { background: #e5e7eb; color: #374151; }
  .btn-info      { background: #0ea5e9; color: white; }
  .output { margin-top: 1rem; padding: 1rem; border-radius: 10px; font-family: monospace; font-size: .85rem; white-space: pre-wrap; line-height: 1.6; }
  .output.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
  .output.error   { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
  .output.info    { background: #e0f2fe; color: #075985; border: 1px solid #bae6fd; }
  .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
  @media (max-width: 640px) { .grid2 { grid-template-columns: 1fr; } }
  .warn-box { background: #fef3c7; border: 1px solid #fcd34d; border-radius: 10px; padding: .75rem 1rem; font-size: .85rem; color: #92400e; margin-bottom: 1rem; }
</style>
</head>
<body>

<div class="topbar">
  <h1>🩺 Diagnóstico — Pastelería</h1>
  <form method="POST"><button name="logout">Cerrar sesión</button></form>
</div>

<div class="container">

  <div class="warn-box">
    ⚠️ <strong>Seguridad:</strong> Elimina este archivo (<code>public/diagnostico.php</code>) una vez que termines de configurar el servidor.
  </div>

  <?php if ($output): ?>
  <div class="card">
    <h2>📋 Resultado</h2>
    <div class="output <?= $outputType ?>"><?= htmlspecialchars($output) ?></div>
  </div>
  <?php endif; ?>

  <!-- ACCIONES -->
  <div class="card">
    <h2>⚡ Acciones</h2>
    <div class="actions">
      <form method="POST">
        <button class="btn btn-primary" name="migrate" onclick="return confirm('¿Ejecutar migraciones pendientes?')">
          🚀 Ejecutar migraciones
        </button>
      </form>
      <form method="POST">
        <button class="btn btn-info" name="migrate_status">📋 Estado de migraciones</button>
      </form>
      <form method="POST">
        <button class="btn btn-secondary" name="cache_clear">🧹 Limpiar cache</button>
      </form>
      <form method="POST">
        <button class="btn btn-secondary" name="storage_link">🔗 Storage link</button>
      </form>
      <form method="POST">
        <button class="btn btn-secondary" name="fix_storage">📁 Crear directorios storage</button>
      </form>
      <form method="POST">
        <button class="btn btn-danger" name="migrate_fresh"
          onclick="return confirm('⚠️ PELIGRO: Esto borrará TODOS los datos y recreará las tablas. ¿Continuar?')">
          💥 Migrate:fresh (borra todo)
        </button>
      </form>
    </div>
  </div>

  <div class="grid2">

    <!-- BASE DE DATOS -->
    <div class="card">
      <h2>🗄️ Base de Datos</h2>
      <table>
        <tr><td>Estado</td><td><span class="badge <?= $dbStatus === 'Conectado ✅' ? 'ok' : 'fail' ?>"><?= $dbStatus ?></span></td></tr>
        <tr><td>Base de datos</td><td><?= htmlspecialchars($dbName) ?></td></tr>
        <tr><td>Driver</td><td><?= config('database.default') ?></td></tr>
        <tr><td>Host</td><td><?= config('database.connections.mysql.host') ?>:<?= config('database.connections.mysql.port') ?></td></tr>
        <?php if ($dbError): ?>
        <tr><td colspan="2"><span class="badge fail"><?= htmlspecialchars($dbError) ?></span></td></tr>
        <?php endif; ?>
        <tr><td>Migraciones pendientes</td><td>
          <span class="badge <?= $pendingMigrations > 0 ? 'warn' : 'ok' ?>">
            <?= $pendingMigrations > 0 ? "$pendingMigrations pendientes" : 'Al día ✅' ?>
          </span>
        </td></tr>
      </table>
    </div>

    <!-- ENTORNO -->
    <div class="card">
      <h2>⚙️ Entorno Laravel</h2>
      <table>
        <tr><td>Laravel</td><td><?= app()->version() ?></td></tr>
        <tr><td>PHP</td><td><?= PHP_VERSION ?></td></tr>
        <tr><td>Entorno</td><td><span class="badge <?= $appEnv === 'production' ? 'ok' : 'warn' ?>"><?= $appEnv ?></span></td></tr>
        <tr><td>Debug</td><td><span class="badge <?= config('app.debug') ? 'warn' : 'ok' ?>"><?= $appDebug ?></span></td></tr>
        <tr><td>APP_KEY</td><td><span class="badge <?= $appKey ? 'ok' : 'fail' ?>"><?= $appKey ? 'Configurado ✅' : 'Falta ❌' ?></span></td></tr>
        <tr><td>APP_URL</td><td><?= htmlspecialchars($appUrl) ?></td></tr>
        <tr><td>.env</td><td><span class="badge <?= $envExists ? 'ok' : 'fail' ?>"><?= $envExists ? 'Existe ✅' : 'No existe ❌' ?></span></td></tr>
      </table>
    </div>

    <!-- PERMISOS -->
    <div class="card">
      <h2>📁 Permisos de directorios</h2>
      <table>
        <?php foreach ($dirs as $dir => $status): ?>
        <tr>
          <td><code><?= $dir ?></code></td>
          <td><?= $status ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>

    <!-- EXTENSIONES PHP -->
    <div class="card">
      <h2>🧩 Extensiones PHP</h2>
      <table>
        <?php foreach ($extensions as $ext): ?>
        <tr>
          <td><?= $ext ?></td>
          <td><?php if (extension_loaded($ext)): ?>
            <span class="badge ok">Cargada ✅</span>
          <?php else: ?>
            <span class="badge fail">Falta ❌</span>
          <?php endif; ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>

  </div>

  <!-- STORAGE LINK -->
  <div class="card">
    <h2>🔗 Storage / public link</h2>
    <?php
    $linkPath = $basePath . '/public/storage';
    $targetPath = $basePath . '/storage/app/public';
    $linkExists = is_link($linkPath) || is_dir($linkPath);
    ?>
    <table>
      <tr><td>public/storage link</td><td><span class="badge <?= $linkExists ? 'ok' : 'warn' ?>"><?= $linkExists ? 'Existe ✅' : 'No existe — ejecutar Storage link ⚠️' ?></span></td></tr>
      <tr><td>storage/app/public</td><td><span class="badge <?= is_dir($targetPath) ? 'ok' : 'fail' ?>"><?= is_dir($targetPath) ? 'Existe ✅' : 'No existe ❌' ?></span></td></tr>
    </table>
  </div>

</div>
</body>
</html>

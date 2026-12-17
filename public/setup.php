<?php
$base = dirname(__DIR__);
$ok = [];
$err = [];

$dirs = [
    "$base/storage",
    "$base/storage/app",
    "$base/storage/app/public",
    "$base/storage/logs",
    "$base/storage/framework",
    "$base/storage/framework/cache",
    "$base/storage/framework/cache/data",
    "$base/storage/framework/sessions",
    "$base/storage/framework/views",
    "$base/bootstrap/cache",
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true) ? $ok[] = "Creado: $dir" : $err[] = "Error creando: $dir";
    } else {
        chmod($dir, 0775);
        $ok[] = "Permisos OK: $dir";
    }
}

// Limpiar cualquier cache de bootstrap corrupta
foreach (["$base/bootstrap/cache/config.php", "$base/bootstrap/cache/routes-v7.php"] as $f) {
    if (file_exists($f)) { unlink($f); $ok[] = "Eliminado cache: $f"; }
}

// Limpiar vistas compiladas (equivalente a php artisan view:clear)
$viewsCleared = 0;
foreach (glob("$base/storage/framework/views/*.php") ?: [] as $viewFile) {
    if (is_file($viewFile) && unlink($viewFile)) {
        $viewsCleared++;
    }
}
$ok[] = "Vistas compiladas limpiadas: $viewsCleared";

// Crear storage/logs/laravel.log si no existe
$log = "$base/storage/logs/laravel.log";
if (!file_exists($log)) { file_put_contents($log, ""); chmod($log, 0664); $ok[] = "Log creado"; }

echo "<style>body{font-family:sans-serif;max-width:800px;margin:2rem auto;} .ok{color:green;} .err{color:red;}</style>";
echo "<h2>Setup completado</h2>";
foreach ($ok  as $m) echo "<p class='ok'>✅ $m</p>";
foreach ($err as $m) echo "<p class='err'>❌ $m</p>";
echo "<hr><p>PHP " . PHP_VERSION . "</p>";
echo "<p>storage/logs writable: " . (is_writable("$base/storage/logs") ? '✅' : '❌') . "</p>";
echo "<p>bootstrap/cache writable: " . (is_writable("$base/bootstrap/cache") ? '✅' : '❌') . "</p>";
echo "<p><strong>Listo. Ahora visita <a href='/'>la app</a></strong></p>";

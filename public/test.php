<?php
echo '<h2>PHP OK — ' . PHP_VERSION . '</h2>';
$base = dirname(__DIR__);
echo '<p>storage/logs writable: '    . (is_writable("$base/storage/logs")         ? '✅ SI' : '❌ NO') . '</p>';
echo '<p>bootstrap/cache writable: ' . (is_writable("$base/bootstrap/cache")       ? '✅ SI' : '❌ NO') . '</p>';
echo '<p>vendor/autoload exists: '   . (file_exists("$base/vendor/autoload.php")   ? '✅ SI' : '❌ NO') . '</p>';
echo '<p>.env exists: '              . (file_exists("$base/.env")                  ? '✅ SI' : '❌ NO') . '</p>';

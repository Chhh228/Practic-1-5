<?php
declare(strict_types=1);
header('Content-Type: text/plain; charset=utf-8');
echo "PHP: " . PHP_VERSION . PHP_EOL;
foreach (['upload_max_filesize','post_max_size','max_file_uploads','file_uploads'] as $key) echo $key . ' = ' . ini_get($key) . PHP_EOL;
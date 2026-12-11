<?php
declare(strict_types=1);
$name = basename((string)($_POST['file'] ?? ''));
$path = __DIR__ . '/uploads/' . $name;
if ($name !== '' && is_file($path) && unlink($path)) {
    file_put_contents(__DIR__.'/log.txt', date('c') . " Удаление: {$name}\n", FILE_APPEND);
    $msg = 'Файл удалён';
} else $msg = 'Файл не найден или не удалось удалить';
header('Location: index.php?msg=' . urlencode($msg)); exit;
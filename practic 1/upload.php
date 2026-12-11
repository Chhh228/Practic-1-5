<?php
declare(strict_types=1);
function fail(string $message): never { header('Location: index.php?error=' . urlencode($message)); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Некорректный запрос.');
// При превышении post_max_size PHP оставляет $_POST и $_FILES пустыми.
$contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
$postLimit = (string)ini_get('post_max_size');
function toBytes(string $value): int {
    $value = trim($value); $unit = strtolower(substr($value, -1)); $number = (float)$value;
    return (int)($number * match($unit) {'g'=>1073741824,'m'=>1048576,'k'=>1024,default=>1});
}
if ($contentLength > 0 && $contentLength > toBytes($postLimit) && empty($_FILES)) fail("Превышен post_max_size ({$postLimit}).");
if (!isset($_FILES['userfile'])) fail('Файл не получен.');
$file = $_FILES['userfile'];
if ($file['error'] === UPLOAD_ERR_NO_FILE) fail('Файл не выбран.');
if ($file['error'] === UPLOAD_ERR_INI_SIZE) fail('Превышен upload_max_filesize (' . ini_get('upload_max_filesize') . ').');
if ($file['error'] !== UPLOAD_ERR_OK) fail('Ошибка загрузки файла. Код: ' . $file['error']);
if ($file['size'] > 5 * 1024 * 1024) fail('Размер файла больше 5 МБ.');
$allowed = ['jpg','jpeg','png','gif','pdf','txt','docx','xlsx','zip'];
$original = basename((string)$file['name']);
$ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
if (!in_array($ext, $allowed, true)) fail('Недопустимое расширение файла.');
$name = preg_replace('/[^A-Za-zА-Яа-яЁё0-9._-]+/u', '_', $original) ?: 'file.' . $ext;
$targetDir = __DIR__ . '/uploads';
if (!is_dir($targetDir)) mkdir($targetDir, 0775, true);
$target = $targetDir . '/' . $name;
if (file_exists($target)) {
    $info = pathinfo($name);
    $name = $info['filename'] . '_' . date('Ymd_His') . '.' . ($info['extension'] ?? '');
    $target = $targetDir . '/' . $name;
}
if (!move_uploaded_file($file['tmp_name'], $target)) fail('Не удалось сохранить файл.');
file_put_contents(__DIR__.'/log.txt', date('c') . " Загрузка: {$name}\n", FILE_APPEND);
header('Location: index.php?msg=' . urlencode('Файл загружен')); exit;
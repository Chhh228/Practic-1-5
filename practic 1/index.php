<?php
declare(strict_types=1);
$dir = __DIR__ . '/uploads';
if (!is_dir($dir)) mkdir($dir, 0775, true);
function formatSize(int $bytes): string {
    if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' МБ';
    if ($bytes >= 1024) return number_format($bytes / 1024, 1) . ' КБ';
    return $bytes . ' Б';
}
$files = array_values(array_filter(scandir($dir) ?: [], fn($f) => $f !== '.' && $f !== '..' && is_file($dir . '/' . $f)));
usort($files, fn($a,$b) => filemtime($dir.'/'.$b) <=> filemtime($dir.'/'.$a));
$total = array_sum(array_map(fn($f) => filesize($dir.'/'.$f), $files));
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Файловый менеджер</title><link rel="stylesheet" href="style.css"></head><body>
<main><h1>Файловый менеджер</h1>
<?php if (isset($_GET['msg'])): ?><p class="success"><?= htmlspecialchars((string)$_GET['msg']) ?></p><?php endif; ?>
<?php if (isset($_GET['error'])): ?><p class="error"><?= htmlspecialchars((string)$_GET['error']) ?></p><?php endif; ?>
<p class="muted">Ограничения сервера: upload_max_filesize = <?= htmlspecialchars((string)ini_get('upload_max_filesize')) ?>,
post_max_size = <?= htmlspecialchars((string)ini_get('post_max_size')) ?></p>
<form action="upload.php" method="post" enctype="multipart/form-data">
<label>Выберите файл <input type="file" name="userfile" required></label><button>Загрузить</button></form>
<h2>Файлы</h2>
<?php if (!$files): ?><p>Файлов пока нет</p><?php else: ?>
<table><thead><tr><th>№</th><th>Имя файла</th><th>Размер</th><th>Дата загрузки</th><th>Действие</th></tr></thead><tbody>
<?php foreach ($files as $i=>$file): $safe=rawurlencode($file); ?>
<tr><td><?= $i+1 ?></td><td><a href="uploads/<?= $safe ?>" download><?= htmlspecialchars($file) ?></a></td>
<td><?= formatSize((int)filesize($dir.'/'.$file)) ?></td><td><?= date('d.m.Y H:i', filemtime($dir.'/'.$file)) ?></td>
<td><form class="inline" action="delete.php" method="post" onsubmit="return confirm('Удалить файл?')"><input type="hidden" name="file" value="<?= htmlspecialchars($file, ENT_QUOTES) ?>"><button class="danger">Удалить</button></form></td></tr>
<?php endforeach; ?></tbody></table>
<?php endif; ?><p><b>Всего файлов:</b> <?= count($files) ?>, <b>общий размер:</b> <?= formatSize($total) ?></p>
<p><a href="info.php">Настройки PHP</a></p></main></body></html>
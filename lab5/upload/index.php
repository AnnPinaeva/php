<?php
declare(strict_types=1);

// III. Из содержимого текущей папки выбираем только изображения.
$images = [];
foreach (scandir(__DIR__) as $name) {
    $path = __DIR__ . '/' . $name;
    if (is_file($path) && @getimagesize($path) !== false) {
        $images[] = rawurlencode($name);
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Галерея изображений</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main>
    <nav><a href="../../index.php">← Все работы</a> <a href="../upload.php">Загрузить JPEG →</a></nav>
    <p class="label">Лабораторная работа №5 · III</p>
    <h1>Галерея изображений</h1>
    <?php if (!$images): ?>
        <p>В галерее пока нет изображений. <a href="../upload.php">Добавить первое</a></p>
    <?php else: ?>
        <div class="gallery">
            <?php foreach ($images as $i => $src): ?>
                <a href="<?= $src ?>"><img src="<?= $src ?>" loading="lazy" alt="Изображение №<?= $i + 1 ?>"></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>

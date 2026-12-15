<?php
declare(strict_types=1);

$number = 2;
require __DIR__ . '/savepage.inc.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Страница 2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <p class="label">Лабораторная работа №6 · Сессии</p>
    <h1>Страница 2</h1>
    <?php include __DIR__ . '/menu.inc.php'; ?>
    <?php include __DIR__ . '/visited.inc.php'; ?>
    <a href="../index.php">← Все работы</a>
</main>
</body>
</html>

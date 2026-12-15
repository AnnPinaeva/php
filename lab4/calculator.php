<?php
declare(strict_types=1);

require_once __DIR__ . '/site/inc/lib.inc.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Калькулятор</title>
    <link rel="stylesheet" href="site/style.css">
</head>
<body class="single">
<main>
    <a href="../index.php">← Все лабораторные работы</a>
    <h1>Калькулятор</h1>
    <?php include __DIR__ . '/site/calc.php'; ?>
</main>
</body>
</html>

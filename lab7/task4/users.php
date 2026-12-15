<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

require __DIR__ . '/src/Classes/User.php';
require __DIR__ . '/src/Classes/SuperUser.php';

$user1 = new User('Мария', 'maria', 'demo-1');
$user2 = new User('Иван', 'ivan', 'demo-2');
$user3 = new User('Елена', 'elena', 'demo-3');
$user = new SuperUser('Алексей', 'alex', 'demo-4', 'Администратор');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторная №7 — Пространство имён</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main>
    <nav><a href="../../index.php">Все работы</a> · <a href="../users.php">Лабораторная №7</a></nav>
    <p class="label">Лабораторная работа №7 · Задание 4 из 6</p>
    <h1>Пространство имён</h1>
    <p class="intro">Оба класса находятся в <code>App\Classes</code>. Оператор <code>use</code> позволяет обращаться к ним по коротким именам.</p>
    <section>
        <h2>Пользователи</h2>
        <ul>
            <li><?php $user1->showInfo(); ?></li>
            <li><?php $user2->showInfo(); ?></li>
            <li><?php $user3->showInfo(); ?></li>
            <li><?php $user->showInfo(); ?></li>
        </ul>
        <h2>Удаление объектов</h2>
        <?php unset($user1, $user2, $user3, $user); ?>
    </section>
    <footer>
        <a href="https://github.com/AnnPinaeva/php/tree/main/lab7/task4">Исходный код</a>
        <a href="../task5/users.php">Далее · Автозагрузка →</a>
    </footer>
</main>
</body>
</html>

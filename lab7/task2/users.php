<?php
declare(strict_types=1);

require __DIR__ . '/src/Classes/User.php';

$user1 = new User('Мария', 'maria', 'demo-1');
$user2 = new User('Иван', 'ivan', 'demo-2');
$user3 = new User('Елена', 'elena', 'demo-3');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторная №7 — Конструктор и деструктор</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main>
    <nav><a href="../../index.php">Все работы</a> · <a href="../users.php">Лабораторная №7</a></nav>
    <p class="label">Лабораторная работа №7 · Задание 2 из 6</p>
    <h1>Конструктор и деструктор</h1>
    <p class="intro">Конструктор принимает три строки и сразу объявляет свойства. После <code>unset()</code> деструктор выводит логин каждого пользователя.</p>
    <section>
        <h2>Пользователи</h2>
        <ul>
            <li><?php $user1->showInfo(); ?></li>
            <li><?php $user2->showInfo(); ?></li>
            <li><?php $user3->showInfo(); ?></li>
        </ul>
        <h2>Удаление объектов</h2>
        <?php unset($user1, $user2, $user3); ?>
    </section>
    <footer>
        <a href="https://github.com/AnnPinaeva/php/tree/main/lab7/task2">Исходный код</a>
        <a href="../task3/users.php">Далее · Наследование →</a>
    </footer>
</main>
</body>
</html>

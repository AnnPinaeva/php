<?php
declare(strict_types=1);

require __DIR__ . '/src/Classes/User.php';

$user1 = new User();
$user1->name = 'Мария';
$user1->login = 'maria';
$user1->setPassword('demo-1');

$user2 = new User();
$user2->name = 'Иван';
$user2->login = 'ivan';
$user2->setPassword('demo-2');

$user3 = new User();
$user3->name = 'Елена';
$user3->login = 'elena';
$user3->setPassword('demo-3');

?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторная №7 — Класс User</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main>
    <nav><a href="../../index.php">Все работы</a> · <a href="../users.php">Лабораторная №7</a></nav>
    <p class="label">Лабораторная работа №7 · Задание 1 из 6</p>
    <h1>Класс User</h1>
    <p class="intro">У трёх объектов разные значения свойств. Имя и логин задаются напрямую, а приватный пароль — методом <code>setPassword()</code>.</p>
    <section>
        <h2>Пользователи</h2>
        <ul>
            <li><?php $user1->showInfo(); ?></li>
            <li><?php $user2->showInfo(); ?></li>
            <li><?php $user3->showInfo(); ?></li>
        </ul>
    </section>
    <footer>
        <a href="https://github.com/AnnPinaeva/php/tree/main/lab7/task1">Исходный код</a>
        <a href="../task2/users.php">Далее · Конструктор и деструктор →</a>
    </footer>
</main>
</body>
</html>

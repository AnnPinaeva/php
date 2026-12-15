<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

/**
 * Загружает классы App из каталога src по полному имени класса.
 *
 * @param string $class Имя класса вместе с пространством имён.
 */
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $path = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__ . '/src/' . $path . '.php';
    if (is_file($file)) {
        include $file;
    }
});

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
    <title>Лабораторная №7 — Автозагрузка</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main>
    <nav><a href="../../index.php">Все работы</a> · <a href="../users.php">Лабораторная №7</a></nav>
    <p class="label">Лабораторная работа №7 · Задание 5 из 6</p>
    <h1>Автозагрузка</h1>
    <p class="intro">При первом вызове <code>new User()</code> автозагрузчик находит файл <code>src/Classes/User.php</code>. Для <code>SuperUser</code> действует то же правило.</p>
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
        <a href="https://github.com/AnnPinaeva/php/tree/main/lab7/task5">Исходный код</a>
        <a href="../task6/index.html">Далее · Диаграмма классов →</a>
    </footer>
</main>
</body>
</html>

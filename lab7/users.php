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
    <title>Лабораторная №7 — Объектно-ориентированное программирование</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <nav><a href="../index.php">Все работы</a></nav>
    <p class="label">Лабораторная работа №7</p>
    <h1>Объектно-ориентированное программирование</h1>
    <h2>Ход работы</h2>
    <ol class="steps">
        <li><a href="task1/users.php"><span>01</span> Класс User</a></li>
        <li><a href="task2/users.php"><span>02</span> Конструктор и деструктор</a></li>
        <li><a href="task3/users.php"><span>03</span> Наследование</a></li>
        <li><a href="task4/users.php"><span>04</span> Пространство имён</a></li>
        <li><a href="task5/users.php"><span>05</span> Автозагрузка</a></li>
        <li><a href="task6/index.html"><span>06</span> Диаграмма классов</a></li>
    </ol>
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
        <a href="https://github.com/AnnPinaeva/php/blob/main/lab7/users.php">Исходный код</a>
        <a href="task6/index.html">Диаграмма классов →</a>
    </footer>
</main>
</body>
</html>

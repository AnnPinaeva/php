<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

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
    <title>Лабораторная работа №7 — Пользователи</title>
    <style>
        body { max-width: 44rem; margin: 3rem auto; padding: 0 1rem; font: 1rem/1.6 Arial, sans-serif; color: #24364b; }
        h2 { margin-top: 2rem; color: #216592; border-bottom: 1px solid #cad9e5; }
        li, p { margin: .5rem 0; }
    </style>
</head>
<body>
    <h1>Пользователи</h1>
    <ul>
        <li><?php $user1->showInfo(); ?></li>
        <li><?php $user2->showInfo(); ?></li>
        <li><?php $user3->showInfo(); ?></li>
        <li><?php $user->showInfo(); ?></li>
    </ul>

    <h2>Удаление объектов</h2>
    <?php unset($user1, $user2, $user3, $user); ?>
</body>
</html>

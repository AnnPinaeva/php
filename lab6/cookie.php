<?php
declare(strict_types=1);

/** Возвращает форму слова «раз» с учётом чисел 12–14. */
function timesWord(int $number): string
{
    $last = $number % 10;
    $pair = $number % 100;
    return $last >= 2 && $last <= 4 && ($pair < 12 || $pair > 14) ? 'раза' : 'раз';
}

// I.1. Читаем предыдущие значения и обновляем cookie на одни сутки.
$visits = filter_var($_COOKIE['visits'] ?? 0, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => PHP_INT_MAX - 1],
]);
$visits = (int) $visits + 1;
$lastVisit = '';
if (isset($_COOKIE['last_visit']) && is_string($_COOKIE['last_visit'])) {
    $lastVisit = htmlspecialchars(trim($_COOKIE['last_visit']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$options = ['expires' => time() + 86400, 'httponly' => true, 'samesite' => 'Lax'];
setcookie('visits', (string) $visits, $options);
setcookie('last_visit', date('d-m-Y H:i:s'), $options);
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Последний визит</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <a href="../index.php">← Все работы</a>
    <p class="label">Лабораторная работа №6 · Cookie</p>
    <h1>Последний визит</h1>
    <!-- I.2. Сведения из предыдущего запроса -->
    <section>
        <?php if ($visits === 1): ?>
            <h2>Добро пожаловать!</h2>
        <?php else: ?>
            <h2>Вы зашли на страницу <?= $visits ?> <?= timesWord($visits) ?></h2>
            <?php if ($lastVisit !== ''): ?>
                <p>Последнее посещение: <?= $lastVisit ?></p>
            <?php endif; ?>
        <?php endif; ?>
        <a class="button" href="cookie.php">Посетить ещё раз</a>
    </section>
    <a href="page1.php">Перейти к заданию с сессиями →</a>
</main>
</body>
</html>

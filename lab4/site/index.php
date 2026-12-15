<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/lib.inc.php';
require __DIR__ . '/inc/data.inc.php';

// I. Инициализация заголовков страницы по параметру GET.
$title = 'Сайт нашей школы';
$header = "$welcome, Гость!";
$id = is_string($_GET['id'] ?? '') ? strtolower(strip_tags(trim($_GET['id'] ?? ''))) : '';

switch ($id) {
    case 'about':
        $title = 'О сайте';
        $header = 'О нашем сайте';
        break;
    case 'contact':
        $title = 'Контакты';
        $header = 'Обратная связь';
        session_name('SCHOOLFORM');
        session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
        break;
    case 'table':
        $title = 'Таблица умножения';
        $header = 'Таблица умножения';
        break;
    case 'calc':
        $title = 'Он-лайн калькулятор';
        $header = 'Калькулятор';
        break;
    default:
        $id = '';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<main>
    <h1><?= $header ?></h1>
    <!-- Область основного контента -->
    <?php
    switch ($id) {
        case 'about':
            include __DIR__ . '/about.php';
            break;
        case 'contact':
            include __DIR__ . '/contact.php';
            break;
        case 'table':
            include __DIR__ . '/table.php';
            break;
        case 'calc':
            include __DIR__ . '/calc.php';
            break;
        default:
            include __DIR__ . '/inc/index.inc.php';
    }
    ?>
</main>
<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>

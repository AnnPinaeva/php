<?php
declare(strict_types=1);

const BOOK_FILE = __DIR__ . '/db/users.txt';

/** Готовит одно поле записи, исключая разрывы строк и HTML-разметку. */
function cleanName(string $field): string
{
    $value = $_POST[$field] ?? '';
    if (!is_string($value)) {
        return '';
    }
    $name = trim(preg_replace('/[\s\p{C}]+/u', ' ', strip_tags($value)) ?? '');
    return htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// I.1. Записываем одного посетителя в одну строку.
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = cleanName('fname');
    $last = cleanName('lname');
    if ($first === '' || $last === '' || strlen($first) > 480 || strlen($last) > 480) {
        $error = 'Укажите имя и фамилию длиной до 80 символов каждое.';
    } else {
        $line = $first . ' ' . $last . PHP_EOL;
        $file = @fopen(BOOK_FILE, 'ab');
        $saved = false;
        if ($file !== false) {
            if (flock($file, LOCK_EX)) {
                $saved = fwrite($file, $line) === strlen($line);
                fflush($file);
                flock($file, LOCK_UN);
            }
            fclose($file);
        }
        if ($saved) {
            header('Location: file.php', true, 303);
            exit;
        }
        $error = 'Не удалось сохранить запись.';
    }
}

// I.2. Читаем строки и определяем размер файла в байтах.
$lines = [];
$size = 0;
if (is_file(BOOK_FILE)) {
    $lines = @file(BOOK_FILE, FILE_IGNORE_NEW_LINES);
    $size = filesize(BOOK_FILE);
    if ($lines === false) {
        $error = 'Не удалось прочитать гостевую книгу.';
        $lines = [];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Гостевая книга · Работа с файлами</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <nav><a href="../index.php">← Все работы</a> <a href="upload.php">Загрузка файлов →</a></nav>
    <p class="label">Лабораторная работа №5 · I</p>
    <h1>Гостевая книга</h1>
    <div class="columns">
        <section>
            <h2>Заполните форму</h2>
            <p>Имя и фамилия появятся в открытом списке.</p>
            <?php if ($error !== ''): ?><p role="alert"><?= $error ?></p><?php endif; ?>
            <form method="post" action="file.php">
                <label>Имя<input type="text" name="fname" maxlength="80" required></label>
                <label>Фамилия<input type="text" name="lname" maxlength="80" required></label>
                <button type="submit">Отправить!</button>
            </form>
        </section>
        <section class="sheet">
            <h2>Посетители</h2>
            <?php if ($lines): ?>
                <ol>
                    <?php foreach ($lines as $line): ?>
                        <li><?= htmlspecialchars($line, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false) ?></li>
                    <?php endforeach; ?>
                </ol>
            <?php else: ?>
                <p>Пока нет записей.</p>
            <?php endif; ?>
            <small>Размер файла: <?= $size ?> байт</small>
        </section>
    </div>
</main>
</body>
</html>

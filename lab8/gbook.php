<?php
declare(strict_types=1);

/**
 * Читает строковое поле формы и убирает пробелы по краям.
 *
 * @param string $key Имя поля в массиве $_POST.
 * @return string Значение поля или пустая строка, если нет текстового значения.
 */
function field(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/**
 * Готовит текст к выводу в HTML без повторного кодирования сущностей.
 *
 * @param string $text Текст из формы или из таблицы msgs.
 * @return string Текст для вывода на странице.
 */
function html(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
}

/**
 * Экранирует текст формы для вставки в строковый литерал MySQL.
 *
 * @param mysqli $db Соединение с установленной кодировкой.
 * @param string $text Проверенное значение поля.
 * @return string Значение без внешних кавычек для INSERT.
 */
function sqlText(mysqli $db, string $text): string
{
    return mysqli_real_escape_string($db, html($text));
}

/**
 * Запрашивает страницу заново после изменения данных, чтобы не повторить операцию.
 *
 * @return void После отправки заголовка скрипт завершает работу.
 */
function redirectToBook(): void
{
    header('Location: gbook.php', true, 303);
    exit;
}

// Один токен на сеанс связывает форму и ссылки удаления с открытой книгой.
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$token = $_SESSION['token'];
session_write_close();
header('Referrer-Policy: no-referrer');

$name = $email = $msg = $error = '';
$result = null;
$count = 0;
$method = $_SERVER['REQUEST_METHOD'];
$isDelete = $method === 'GET' && isset($_GET['del']);

if ($method === 'POST' || $isDelete) {
    $sentToken = $isDelete ? ($_GET['token'] ?? '') : ($_POST['token'] ?? '');
    if (!is_string($sentToken) || !hash_equals($token, $sentToken)) {
        http_response_code(403);
        exit('Обновите страницу гостевой книги и повторите действие.');
    }
}

// Параметры подключения хранятся в config.php. Образец находится в config-sample.php.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    if (!is_file(__DIR__ . '/config.php')) {
        throw new RuntimeException('Нет настроек подключения.');
    }
    require_once __DIR__ . '/config.php';
    $db = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    mysqli_set_charset($db, DB_CHARSET);

    // Задание 1. Проверка формы и добавление сообщения.
    if ($method === 'POST') {
        $name = field('name');
        $email = field('email');
        $msg = field('msg');
        if ($name === '' || $email === '' || $msg === '') {
            $error = 'Заполните все поля.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Проверьте адрес электронной почты.';
        } elseif (mb_strlen(html($name), 'UTF-8') > 100 || mb_strlen(html($email), 'UTF-8') > 100) {
            $error = 'Сократите имя или адрес почты до 100 символов с учётом спецсимволов.';
        } elseif (mb_strlen($msg, 'UTF-8') > 5000) {
            $error = 'Сократите сообщение до 5000 символов.';
        } else {
            $author = sqlText($db, $name);
            $address = sqlText($db, $email);
            $text = sqlText($db, $msg);
            mysqli_query($db, "INSERT INTO msgs (name, email, msg) VALUES ('$author', '$address', '$text')");
            redirectToBook();
        }
    }

    // Изменения обрабатываем до выборки, пока можно отправить заголовок Location.
    // Задание 3. Удаление по положительному целочисленному идентификатору.
    if ($isDelete) {
        $id = filter_var($_GET['del'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id !== false) {
            mysqli_query($db, "DELETE FROM msgs WHERE id = $id");
        }
        redirectToBook();
    }

    // Задание 2. Сначала показываем новые сообщения.
    $result = mysqli_query($db, 'SELECT id, name, email, msg FROM msgs ORDER BY id DESC');
    // Результат SELECT уже получен целиком, поэтому соединение можно закрыть.
    mysqli_close($db);
    $count = mysqli_num_rows($result);
} catch (RuntimeException $exception) {
    http_response_code(503);
    $error = 'Гостевая книга временно недоступна. Попробуйте зайти позже.';
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Гостевая книга</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <header>
        <nav><a href="../index.php">Все работы</a> · <a href="https://github.com/AnnPinaeva/php/tree/main/lab8">Исходный код</a></nav>
        <p class="label">Лабораторная работа №8</p>
        <h1>Гостевая книга</h1>
    </header>
    <div class="columns">
        <section>
            <h2>Оставить запись</h2>
            <?php if ($error !== ''): ?>
                <p class="error" role="alert"><?= html($error) ?></p>
            <?php endif; ?>
            <form action="gbook.php" method="post">
                <input type="hidden" name="token" value="<?= $token ?>">
                <label>Ваше имя
                    <input type="text" name="name" maxlength="100" autocomplete="name" required value="<?= html($name) ?>">
                </label>
                <label>Электронная почта
                    <input type="email" name="email" maxlength="100" autocomplete="email" required value="<?= html($email) ?>">
                </label>
                <label>Сообщение
                    <textarea name="msg" rows="5" maxlength="5000" required><?= html($msg) ?></textarea>
                </label>
                <small>Имя, почта и сообщение будут видны всем посетителям.</small>
                <button type="submit" <?= $result === null ? 'disabled' : '' ?>>Добавить запись</button>
            </form>
        </section>

        <section class="book">
            <h2>Записи <span><?= $result === null ? '—' : $count ?></span></h2>
            <?php if ($result !== null && $count === 0): ?>
                <div class="empty">
                    <svg viewBox="0 0 168 120" width="168" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 103q74-6 153 0" opacity=".3"/>
                        <path d="M119 97q33-25 31-63m-7 38q3-18 20-20-4 17-20 20Zm6-19q-17-10-12-25 14 9 12 25ZM42 98Q12 76 16 54m4 26Q3 78 3 63q12 0 17 17Z" fill="#d8e6d9"/>
                        <path d="m33 53 51-38 51 38v48H33Z" fill="#e1ebe4"/>
                        <path d="M47 64V26h74v38L84 88Z" fill="#fffdf7"/>
                        <path d="M60 42h46M60 51h46M60 60h24" opacity=".45"/>
                        <path d="M33 53 84 85l51-32v48H33Z" fill="#f3f5ea"/>
                        <path d="m33 101 51-35 51 35Z" fill="#fffdf7"/>
                        <circle cx="84" cy="79" r="8" fill="#b35138" stroke="#b35138"/>
                    </svg>
                    <h3>Здесь пока нет записей</h3>
                    <p>Оставьте первое сообщение в книге.</p>
                </div>
            <?php elseif ($result !== null): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <article>
                        <h3><?= html($row['name']) ?></h3>
                        <small><?= html($row['email']) ?></small>
                        <p><?= nl2br(html($row['msg'])) ?></p>
                        <a class="delete" href="gbook.php?del=<?= (int) $row['id'] ?>&amp;token=<?= $token ?>"
                           onclick="return confirm('Удалить эту запись?')">Удалить</a>
                    </article>
                <?php endwhile; ?>
            <?php endif; ?>
        </section>
    </div>
    <details>
        <summary>ER-диаграмма базы данных</summary>
        <p>Одна строка таблицы <code>msgs</code> хранит одно сообщение.
            Ключ <code>id</code> задаёт порядок записей и позволяет удалить ровно одну из них.</p>
        <img src="msgs.png" alt="Таблица msgs. Первичный ключ id, поля name, email и msg.">
        <a href="msgs.puml" download>Скачать исходник PlantUML</a> · <a href="schema.sql" download>Скачать SQL-схему</a>
    </details>
</main>
</body>
</html>

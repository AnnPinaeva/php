<?php
declare(strict_types=1);

if (!function_exists('postText')) {
    header('Location: index.php?id=contact');
    exit;
}

// Лабораторная №5, IV. Адрес получателя хранится вне открытого каталога сайта.
$config = dirname(__DIR__, 3) . '/school-mail.php';
$recipient = getenv('SCHOOL_EMAIL') ?: (is_file($config) ? require $config : '');
$subject = postText('subject');
$body = postText('body');
$error = '';
$sent = false;
$_SESSION['token'] ??= bin2hex(random_bytes(24));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], postText('token'))) {
        $error = 'Обновите страницу и повторите отправку.';
    } elseif ($subject === '' || $body === '') {
        $error = 'Заполните тему и текст письма.';
    } elseif (preg_match('/[\x00-\x1f\x7f]/', $subject) || str_contains($body, "\0")
              || strlen($subject) > 240 || strlen($body) > 10000) {
        $error = 'Проверьте длину полей и уберите переносы строк из темы.';
    } elseif (time() - ($_SESSION['last_mail'] ?? 0) < 60) {
        $error = 'Следующее сообщение можно отправить через минуту.';
    } elseif (!filter_var($recipient, FILTER_VALIDATE_EMAIL) || !function_exists('mail')) {
        $error = 'Отправка почты на сервере пока не настроена.';
    } else {
        $headers = [
            'From' => 'admin@center.ogu',
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
        ];
        $encoded = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $sent = @mail($recipient, $encoded, $body, $headers);
        if ($sent) {
            $_SESSION['last_mail'] = time();
            $_SESSION['token'] = bin2hex(random_bytes(24));
            $subject = $body = '';
        } else {
            $error = 'Почтовый сервер не принял письмо. Попробуйте позже.';
        }
    }
}
?>
<h2>Адрес</h2>
<address>123456 Москва, Малый Американский переулок, 21</address>
<h2>Задайте вопрос</h2>
<?php if ($sent): ?>
    <p role="status">Сервер принял письмо для отправки.</p>
<?php elseif ($error !== ''): ?>
    <p role="alert"><?= $error ?></p>
<?php endif; ?>
<form method="post" action="index.php?id=contact">
    <input type="hidden" name="token" value="<?= escape($_SESSION['token']) ?>">
    <label>Тема письма<input name="subject" required maxlength="100" value="<?= escape($subject) ?>"></label>
    <label>Содержание<textarea name="body" required rows="7" maxlength="4000"><?= escape($body) ?></textarea></label>
    <button type="submit">Отправить</button>
</form>

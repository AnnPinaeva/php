<?php
declare(strict_types=1);

const MAX_SIZE = 10485760;
const UPLOAD_DIR = __DIR__ . '/upload/';

/** Экранирует недоверенные данные о загруженном файле. */
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// II. Проверяем код загрузки и фактический тип временного файла.
$error = '';
$savedName = '';
$mime = 'Не определён';
$file = $_FILES['fupload'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_array($file) || !is_int($file['error'] ?? null)) {
        $file = null;
        $error = 'Файл не получен. Проверьте его размер.';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $error = match ($file['error']) {
            UPLOAD_ERR_NO_FILE => 'Выберите файл.',
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Файл превышает допустимый размер.',
            default => 'Загрузка прервалась. Попробуйте ещё раз.',
        };
    } elseif (!is_uploaded_file($file['tmp_name']) || $file['size'] > MAX_SIZE) {
        $error = 'Допускаются файлы размером до 10 МБ.';
    } else {
        $tmp = $file['tmp_name'];
        $mime = mime_content_type($tmp) ?: 'Не определён';
        $image = @getimagesize($tmp);
        if ($mime !== 'image/jpeg' || !$image || $image[2] !== IMAGETYPE_JPEG) {
            $error = 'Загрузить можно только изображение JPEG.';
        } else {
            $hash = hash_file('sha256', $tmp);
            if ($hash !== false && move_uploaded_file($tmp, UPLOAD_DIR . $hash . '.jpg')) {
                $savedName = $hash . '.jpg';
            } else {
                $error = 'Не удалось сохранить файл в галерее.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Загрузка файла на сервер</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <nav><a href="../index.php">← Все работы</a> <a href="upload/">Открыть галерею →</a></nav>
    <p class="label">Лабораторная работа №5 · II</p>
    <h1>Загрузка файла</h1>
    <div class="columns">
        <section>
            <h2>Выберите изображение</h2>
            <p>JPEG до 10 МБ. Изображение появится в открытой галерее.</p>
            <form enctype="multipart/form-data" action="upload.php" method="post">
                <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_SIZE ?>">
                <input type="file" name="fupload" aria-label="Изображение JPEG" accept="image/jpeg" required>
                <button type="submit">Загрузить</button>
            </form>
            <?php if ($error !== ''): ?><p role="alert"><?= $error ?></p><?php endif; ?>
            <?php if ($savedName !== ''): ?>
                <p role="status">Изображение сохранено. <a href="upload/">Перейти в галерею</a></p>
            <?php endif; ?>
        </section>
        <section class="sheet">
            <h2>Сведения о файле</h2>
            <?php if ($file): ?>
                <dl>
                    <dt>Имя файла</dt><dd><?= escape($file['name']) ?></dd>
                    <dt>Размер</dt><dd><?= $file['size'] ?> байт</dd>
                    <dt>Временное имя</dt><dd><?= escape($file['tmp_name']) ?></dd>
                    <dt>Тип файла</dt><dd><?= escape($mime) ?></dd>
                    <dt>Код ошибки</dt><dd><?= $file['error'] ?></dd>
                    <?php if ($savedName !== ''): ?>
                        <dt>Имя на сервере (SHA-256)</dt><dd><a href="upload/<?= $savedName ?>"><?= $savedName ?></a></dd>
                    <?php endif; ?>
                </dl>
            <?php else: ?>
                <p>После загрузки здесь появятся имя, размер, тип файла и код ошибки.</p>
            <?php endif; ?>
        </section>
    </div>
</main>
</body>
</html>

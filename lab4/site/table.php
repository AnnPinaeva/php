<?php
declare(strict_types=1);

if (!function_exists('postText')) {
    header('Location: index.php?id=table');
    exit;
}

// II. Параметры таблицы передаются методом POST на тот же адрес с id=table.
$cols = $rows = 0;
$color = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cols = abs((int) postText('cols'));
    $rows = abs((int) postText('rows'));
    $color = postText('color');
}
$cols = min($cols ?: 10, 100);
$rows = min($rows ?: 10, 100);
$color = preg_match('/^#[a-f0-9]{6}$/iD', $color) ? $color : '#ffff00';
?>
<form class="line" action="<?= escape($_SERVER['REQUEST_URI']) ?>" method="post">
    <label>Столбцы<input name="cols" type="number" min="1" max="100" value="<?= $cols ?>"></label>
    <label>Строки<input name="rows" type="number" min="1" max="100" value="<?= $rows ?>"></label>
    <label>Цвет заголовков<input name="color" type="color" value="<?= $color ?>"></label>
    <button type="submit">Построить</button>
</form>
<!-- Таблица -->
<div class="scroll" tabindex="0" role="region" aria-label="Таблица умножения">
    <?php drawTable($cols, $rows, $color); ?>
</div>

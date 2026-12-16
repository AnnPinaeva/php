<?php
declare(strict_types=1);

if (!function_exists('postText')) {
    header('Location: index.php?id=calc');
    exit;
}

// III.1. Проверяем операнды и выполняем выбранное действие.
/** Принимает обычную десятичную запись без букв и экспоненты. */
function calculatorNumber(string $field): string
{
    $value = $_POST[$field] ?? '';
    return is_string($value) && preg_match('/^-?(?:[0-9]+(?:[.,][0-9]*)?|[.,][0-9]+)$/D', $value)
        ? $value : '';
}

$num1 = calculatorNumber('num1');
$num2 = calculatorNumber('num2');
$operator = isset($_POST['operator']) ? postText('operator') : '+';
$operators = ['+', '-', '*', '/'];
$result = null;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = str_replace(',', '.', $num1);
    $b = str_replace(',', '.', $num2);
    if (!is_numeric($a) || !is_numeric($b) || !is_finite((float) $a) || !is_finite((float) $b)) {
        $error = 'Введите два числа.';
    } elseif (!isset($_POST['operator']) || !in_array($operator, $operators, true)) {
        $error = 'Выберите действие из списка.';
    } elseif ($operator === '/' && (float) $b === 0.0) {
        $error = 'На ноль делить нельзя.';
    } else {
        $result = match ($operator) {
            '+' => $a + $b,
            '-' => $a - $b,
            '*' => $a * $b,
            '/' => $a / $b,
        };
        if (!is_finite($result)) {
            $error = 'Результат выходит за пределы допустимого диапазона.';
        }
    }
}
?>
<!-- III.2. Ноль также является результатом. -->
<?php if ($error !== ''): ?>
    <p role="alert"><?= $error ?></p>
<?php elseif ($result !== null): ?>
    <p class="answer">Результат: <output><?= $result ?></output></p>
<?php endif; ?>
<form class="line" action="<?= escape($_SERVER['REQUEST_URI']) ?>" method="post">
    <label for="num1">Число 1<input type="text" inputmode="decimal" name="num1" id="num1" required value="<?= escape($num1) ?>"></label>
    <label for="operator">Оператор
        <select name="operator" id="operator">
            <?php foreach ($operators as $sign): ?>
                <option value="<?= $sign ?>" <?= $operator === $sign ? 'selected' : '' ?>><?= $sign ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label for="num2">Число 2<input type="text" inputmode="decimal" name="num2" id="num2" required value="<?= escape($num2) ?>"></label>
    <button type="submit">Считать!</button>
</form>
<script>
// При наборе разрешаем также промежуточные значения, например «-» и «0,».
for (const field of document.querySelectorAll('#num1, #num2')) {
    const decimal = /^-?[0-9]*(?:[.,][0-9]*)?$/;
    let previous = field.value;

    field.addEventListener('beforeinput', event => {
        if (event.data == null) return;
        const next = field.value.slice(0, field.selectionStart)
            + event.data + field.value.slice(field.selectionEnd);
        if (!decimal.test(next)) event.preventDefault();
    });

    // Вставку и автозаполнение не всегда можно отменить в beforeinput.
    field.addEventListener('input', () => {
        if (decimal.test(field.value)) {
            previous = field.value;
        } else {
            field.value = previous;
        }
    });
}
</script>

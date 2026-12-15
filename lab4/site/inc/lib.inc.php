<?php
declare(strict_types=1);

/** Экранирует текст для вывода в HTML. */
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Читает строку из POST, отбрасывая теги и крайние пробелы. */
function postText(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim(strip_tags($value)) : '';
}

/**
 * Выводит меню и отмечает текущую страницу.
 * @param array<int, array{link: string, href: string}> $items Пункты меню.
 */
function getMenu(array $items, string $id): void
{
    $current = $id === '' ? 'index.php' : 'index.php?id=' . $id;
    echo '<ul>';
    foreach ($items as $item) {
        $active = $item['href'] === $current ? ' aria-current="page"' : '';
        echo '<li><a href="' . escape($item['href']) . '"' . $active . '>' . escape($item['link']) . '</a></li>';
    }
    echo '</ul>';
}

/** Рисует таблицу умножения и выделяет первую строку и первый столбец. */
function drawTable(int $cols, int $rows, string $color): void
{
    $rgb = hexdec(substr($color, 1));
    $brightness = 299 * ($rgb >> 16) + 587 * (($rgb >> 8) & 255) + 114 * ($rgb & 255);
    $ink = $brightness < 128000 ? 'white' : 'black';
    echo '<table style="--fill:' . escape($color) . ';--ink:' . $ink . '">';
    for ($row = 1; $row <= $rows; $row++) {
        echo '<tr>';
        for ($col = 1; $col <= $cols; $col++) {
            $value = $row * $col;
            if ($row === 1 || $col === 1) {
                $scope = $row === 1 ? 'col' : 'row';
                echo "<th scope=\"$scope\">$value</th>";
            } else {
                echo "<td>$value</td>";
            }
        }
        echo '</tr>';
    }
    echo '</table>';
}

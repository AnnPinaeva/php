<?php
declare(strict_types=1);

$leftMenu = [
    ['link' => 'Домой',             'href' => 'index.php'],
    ['link' => 'О нас',             'href' => 'index.php?id=about'],
    ['link' => 'Контакты',          'href' => 'index.php?id=contact'],
    ['link' => 'Таблица умножения', 'href' => 'index.php?id=table'],
    ['link' => 'Калькулятор',       'href' => 'index.php?id=calc'],
];

// Интервалы из задания II лабораторной работы №3.
$hour = getdate()['hours'];
$welcome = match (true) {
    $hour < 6  => 'Доброй ночи',
    $hour < 12 => 'Доброе утро',
    $hour < 18 => 'Добрый день',
    $hour < 23 => 'Добрый вечер',
    default    => 'Доброй ночи',
};

<?php
declare(strict_types=1);

$menuItems = [
    'index.php'            => 'Главная',
    'index.php?id=about'   => 'О нас',
    'index.php?id=contact' => 'Контакты',
    'index.php?id=calc'    => 'Калькулятор',
    'index.php?id=table'   => 'Таблица'
];
?>
<nav class="main-menu">
    <ul>
        <?php foreach ($menuItems as $link => $title): ?>
            <li><a href="<?= $link ?>"><?= $title ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>
<hr>

<?php
declare(strict_types=1);
?>
<nav aria-label="Меню">
    <h2>Меню</h2>
    <ul>
        <?php for ($i = 1; $i <= 3; $i++): ?>
            <li><a href="page<?= $i ?>.php" <?= $number === $i ? 'aria-current="page"' : '' ?>>Страница <?= $i ?></a></li>
        <?php endfor; ?>
    </ul>
</nav>

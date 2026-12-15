<?php
declare(strict_types=1);
?>
<!-- II.2. Показываем историю в порядке переходов, включая повторы. -->
<section>
    <h2>Список посещённых страниц</h2>
    <?php if (isset($_SESSION['visited_pages']) && is_array($_SESSION['visited_pages'])): ?>
        <ol>
            <?php foreach ($_SESSION['visited_pages'] as $path): ?>
                <li><?= htmlspecialchars($path, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</section>

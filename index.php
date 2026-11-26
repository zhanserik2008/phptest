<?php
require_once 'inc/cookie.inc.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div>
        <?php if ($visitCounter <= 1 && $lastVisit === ''): ?>
            <p>Спасибо, что зашли на огонек</p>
        <?php else: ?>
            <p>Вы зашли к нам <?= $visitCounter ?> раз</p>
            <?php if ($lastVisit !== ''): ?>
                <p>Последнее посещение: <?= htmlspecialchars($lastVisit, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
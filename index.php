<?php
$pages = [
    'page1.php' => 'Страница 1 (404 Not Found)',
    'page2.php?text=Hello%20World' => 'Страница 2 (Скачивание файла)',
    'page3.php' => 'Страница 3 (Счетчик и редирект)',
    'page4.php' => 'Страница 4 (Статистика)'
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Главная страница</title>
</head>
<body>
    <h1>Список страниц:</h1>
    <ul>
        <?php foreach ($pages as $url => $description): ?>
            <li><a href="<?= $url ?>"><?= $description ?></a></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
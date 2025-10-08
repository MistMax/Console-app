<?php
session_start();
$count = $_SESSION['visit_count'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Страница 4</title>
</head>
<body>
    <h1>Статистика посещений</h1>
    <p>Страница page3.php была открыта <?= $count ?> раз</p>
    <a href="index.php">На главную</a>
</body>
</html>
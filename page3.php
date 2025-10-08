<?php
session_start();

if (!isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count'] = 0;
}

$_SESSION['visit_count']++;

if ($_SESSION['visit_count'] % 3 === 0) {
    header('Location: page4.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Страница 3</title>
</head>
<body>
    <p>Счетчик посещений: <?= $_SESSION['visit_count'] ?></p>
    <p>Редирект произойдет каждое третье посещение</p>
</body>
</html>
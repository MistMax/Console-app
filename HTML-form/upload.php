<?php

if (!isset($_POST['file_name']) || empty(trim($_POST['file_name']))) {
    header('Location: index.html');
    exit;
}

if (!isset($_FILES['content']) || $_FILES['content']['error'] !== UPLOAD_ERR_OK) {
    header('Location: index.html');
    exit;
}

$fileName = trim($_POST['file_name']);
$uploadedFile = $_FILES['content'];

$destination = 'upload/' . $fileName;

if (move_uploaded_file($uploadedFile['tmp_name'], $destination)) {
    $fileSize = filesize($destination);

    echo "<h1>Файл успешно загружен!</h1>";
    echo "<p><strong>Полный путь к файлу:</strong> " . realpath($destination) . "</p>";
    echo "<p><strong>Размер файла:</strong> " . $fileSize . " байт</p>";
    echo "<p><a href='index.html'>Загрузить еще один файл</a></p>";
} else {
    echo "Ошибка при сохранении файла.";
    echo "<p><a href='index.html'>Вернуться к форме</a></p>";
}

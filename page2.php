<?php
if (isset($_GET['text'])) {
    header('Content-Type: text/plain');
    header('Content-Disposition: attachment; filename="download.txt"');
    echo $_GET['text'];
    exit;
}

http_response_code(400);
echo 'Отсутствует параметр text';
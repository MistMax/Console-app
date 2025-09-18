<?php
//Задание 1
echo"Текущий файл: " . __FILE__ . "\n";
echo "Текущая строка: " . __LINE__ . "\n";

//Задание 2
$heredoc_STR = <<<TASK2
Первая строка
    Вторая строка
        Третья строка
TASK2;

$a='Рыба';
$b='человек';

echo "$a рыбою сыта, а $b человеком" . "\n";

//Задание 3
$variable = [];

if ( is_bool($variable) ) {
    $type ="bool";
} elseif (is_float($variable)) {
    $type = "float";
} elseif (is_int($variable) ) {
    $type = "int";
} elseif (is_string($variable) ) {
    $type = "string";
} elseif (is_null($variable) ) {
    $type = "null";
} else {
    $type = "other";
}

echo "ELSEIF: Это тип $type" . "\n";

switch (true) {
    case is_bool($variable):
        $type = "bool";
        break;
    case is_float($variable):
        $type = "float";
        break;
    case is_int($variable):
        $type = "int";
        break;
    case is_string($variable):
        $type = "string";
        break;
    case is_null($variable):
        $type ="null";
        break;
    default:
        $type = "other";
}

echo "SC: Это тип $type";
?>
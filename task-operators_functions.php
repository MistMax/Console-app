<?php

$firstName = readline('Введите имя: ');
$lastName = readline('Введите фамилию: ');
$patronymic = readline('Введите отчество: ');

function formatName($name) {
    return mb_convert_case(mb_strtolower($name), MB_CASE_TITLE, 'UTF-8');
}

$formattedFirstName = formatName($firstName);
$formattedLastName = formatName($lastName);
$formattedPatronymic = formatName($patronymic);

$fullName = $formattedLastName . ' ' . $formattedFirstName . ' ' . $formattedPatronymic;

$firstInitial = mb_substr($formattedFirstName, 0, 1);
$patronymicInitial = mb_substr($formattedPatronymic, 0, 1);

$surnameAndInitials = $formattedLastName . ' ' . $firstInitial . '.' . $patronymicInitial . '.';

$fio = mb_substr($formattedLastName, 0, 1) . $firstInitial . $patronymicInitial;

echo "Полное имя: '" . $fullName . "'\n";
echo "Фамилия и инициалы: '" . $surnameAndInitials . "'\n";
echo "Аббревиатура: '" . $fio . "'\n";
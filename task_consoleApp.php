<?php

$input = trim(fgets(STDIN));

$numbers = explode(" ", $input);

if(count($numbers) !== 2) {
  fwrite(STDERR, "Введите два числа через пробел");
  exit(1);
}

$firstNumber = trim($numbers[0]);
$secondNumber = trim($numbers[1]);

if(!is_numeric($firstNumber) || !is_numeric($secondNumber)) {
  fwrite(STDERR, "Введите пожалуйства число\n");
  exit(1);
}

$firstNumber = (int) $firstNumber;
$secondNumber = (int) $secondNumber;

if($secondNumber == 0 or $firstNumber == 0) {
  fwrite(STDERR, "Делить на 0 нельзя");
  exit(1);
}

$result = $firstNumber / $secondNumber;
fwrite(STDOUT, "Результат: " . $result . "\n");
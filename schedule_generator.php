<?php

function generateScheduleForMonth($year, $month, $startDay = 1) {
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    
    $monthNames = [
        1 => 'Январь', 2 => 'Февраль', 3 => 'Март', 4 => 'Апрель',
        5 => 'Май', 6 => 'Июнь', 7 => 'Июль', 8 => 'Август',
        9 => 'Сентябрь', 10 => 'Октябрь', 11 => 'Ноябрь', 12 => 'Декабрь'
    ];
    $monthName = $monthNames[$month];
    
    echo "\033[1;34m" . $monthName . " " . $year . "\033[0m\n";
    
    $workDays = [];
    $nextWorkDay = $startDay;
    
    while ($nextWorkDay <= $daysInMonth) {
        $timestamp = mktime(0, 0, 0, $month, $nextWorkDay, $year);
        $dayOfWeek = date('N', $timestamp);
        
        // Если рабочий день выпадает на выходные, переносим на понедельник
        if ($dayOfWeek >= 6) {
            $daysToMonday = 8 - $dayOfWeek;
            $nextWorkDay += $daysToMonday;
            
            if ($nextWorkDay > $daysInMonth) {
                break;
            }
            
            $timestamp = mktime(0, 0, 0, $month, $nextWorkDay, $year);
            $dayOfWeek = date('N', $timestamp);
        }
        
        $workDays[] = $nextWorkDay;
        $nextWorkDay += 3;
        
        if ($nextWorkDay > $daysInMonth) {
            break;
        }
    }
    
    // Выводим календарь
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $timestamp = mktime(0, 0, 0, $month, $day, $year);
        $dayOfWeek = date('N', $timestamp);
        
        if (in_array($day, $workDays)) {
            // Рабочий день - зелёный
            echo "\033[32m" . sprintf("%2d", $day) . "\033[0m ";
        } elseif ($dayOfWeek >= 6) {
            // Выходные (суббота, воскресенье) - жёлтый
            echo "\033[33m" . sprintf("%2d", $day) . "\033[0m ";
        } else {
            // Не рабочий день в будни - красный
            echo "\033[31m" . sprintf("%2d", $day) . "\033[0m ";
        }
        
        // Переход на новую строку каждые 7 дней
        if ($day % 7 == 0) {
            echo "\n";
        }
    }
    
    echo "\n";
    
    // Возвращаем следующий возможный рабочий день для следующего месяца
    $lastWorkDay = end($workDays);
    $nextPossibleWorkDay = $lastWorkDay + 3;
    
    return $nextPossibleWorkDay;
}

// Обработка аргументов командной строки
$startYear = date('Y');
$startMonth = date('n');
$monthsCount = 1;

if ($argc >= 3) {
    $startYear = intval($argv[1]);
    $startMonth = intval($argv[2]);
    
    if ($argc >= 4) {
        $monthsCount = intval($argv[3]);
    }
}

// Валидация входных данных
if ($startMonth < 1 || $startMonth > 12) {
    echo "Ошибка: месяц должен быть от 1 до 12\n";
    exit(1);
}

if ($monthsCount < 1) {
    echo "Ошибка: количество месяцев должно быть не менее 1\n";
    exit(1);
}

// Основная программа
echo "Расписание работы (сутки через двое)\n";
echo "=====================================\n\n";

$currentYear = $startYear;
$currentMonth = $startMonth;
$startDay = 1;

for ($i = 0; $i < $monthsCount; $i++) {
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
    $nextStart = generateScheduleForMonth($currentYear, $currentMonth, $startDay);
    
    // Подготавливаем начало для следующего месяца
    $startDay = $nextStart - $daysInMonth;
    
    // Переход к следующему месяцу
    $currentMonth++;
    if ($currentMonth > 12) {
        $currentMonth = 1;
        $currentYear++;
    }
    
    // Добавляем отступ между месяцами, кроме последнего
    if ($i < $monthsCount - 1) {
        echo "\n";
    }
}

// Легенда в конце
echo "\nЛегенда:\n";
echo "\033[32mзелёный\033[0m - рабочий день\n";
echo "\033[33mжёлтый\033[0m - выходные (суббота, воскресенье)\n";
echo "\033[31mкрасный\033[0m - не рабочий день в будни\n";

?>
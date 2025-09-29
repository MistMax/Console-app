<?php
declare(strict_types=1);

const OPERATION_EXIT = 0;
const OPERATION_ADD = 1;
const OPERATION_DELETE = 2;
const OPERATION_PRINT = 3;
const OPERATION_EDIT = 4;
const OPERATION_ADD_QUANTITY = 5;

//Отображает список доступных операций
function getOperations(): array
{
    return [
        OPERATION_EXIT => OPERATION_EXIT . '. Завершить программу.',
        OPERATION_ADD => OPERATION_ADD . '. Добавить товар в список покупок.',
        OPERATION_DELETE => OPERATION_DELETE . '. Удалить товар из списка покупок.',
        OPERATION_PRINT => OPERATION_PRINT . '. Отобразить список покупок.',
        OPERATION_EDIT => OPERATION_EDIT . '. Изменить название товара.',
        OPERATION_ADD_QUANTITY => OPERATION_ADD_QUANTITY . '. Добавить/изменить количество товара.',
        
    ];
}

//Создает товар
function createItem(string $name, int $quantity = 1): array
{
    return [
        'name' => $name,
        'quantity' => $quantity
    ];
}

//Получает название товара
function getItemName(array $item): string
{
    return $item['name'];
}

//Получает количество товара
function getItemQuantity(array $item): int
{
    return $item['quantity'];
}

//Форматирует товар для вывода
function formatItem(array $item): string
{
    $name = getItemName($item);
    $quantity = getItemQuantity($item);
    
    if ($quantity > 1) {
        return "{$name} ({$quantity} шт.)";
    }
    return $name;
}

//Отображает список покупок
function displayShoppingList(array $items): void
{
    if (count($items) > 0) {
        echo 'Ваш список покупок: ' . PHP_EOL;
        foreach ($items as $index => $item) {
            echo ($index + 1) . ". " . formatItem($item) . PHP_EOL;
        }
    } else {
        echo 'Ваш список покупок пуст.' . PHP_EOL;
    }
}

//Отображает интерфейс и запрашивает операцию у пользователя
function displayInterface(array $items): void
{
    displayShoppingList($items);
    echo PHP_EOL . 'Выберите операцию для выполнения: ' . PHP_EOL;
    echo implode(PHP_EOL, getOperations()) . PHP_EOL . '> ';
}

//Запрашивает у пользователя номер операции
function getOperationNumber(): int
{
    return (int)trim(fgets(STDIN));
}

//Проверяет, существует ли операция с указанным номером
function isValidOperation(int $operationNumber): bool
{
    return array_key_exists($operationNumber, getOperations());
}

//Запрашивает у пользователя название товара
function getItemNameInput(string $prompt = "Введите название товара: \n> "): string
{
    echo $prompt;
    return trim(fgets(STDIN));
}

//Запрашивает у пользователя количество товара
function getItemQuantityInput(): int
{
    echo "Введите количество товара: \n> ";
    $quantity = (int)trim(fgets(STDIN));
    
    if ($quantity <= 0) {
        echo "Количество должно быть положительным числом. Установлено значение 1." . PHP_EOL;
        return 1;
    }
    
    return $quantity;
}

//Запрашивает у пользователя номер товара из списка
function getItemIndex(array $items, string $action = "выбрать"): ?int
{
    if (count($items) === 0) {
        echo "Список покупок пуст." . PHP_EOL;
        return null;
    }
    
    displayShoppingList($items);
    echo "Введите номер товара, который хотите {$action}:" . PHP_EOL . '> ';
    $index = (int)trim(fgets(STDIN)) - 1;
    
    if ($index < 0 || $index >= count($items)) {
        echo "Неверный номер товара." . PHP_EOL;
        return null;
    }
    
    return $index;
}

//Добавляет товар в список покупок
function addItem(array $items): array
{
    $itemName = getItemNameInput("Введите название товара для добавления в список: \n> ");
    
    // Проверяем, существует ли уже товар с таким названием
    foreach ($items as $existingItem) {
        if (getItemName($existingItem) === $itemName) {
            echo "Товар '{$itemName}' уже есть в списке. Хотите добавить количество? (y/n)\n> ";
            $answer = trim(fgets(STDIN));
            
            if (strtolower($answer) === 'y') {
                return addQuantityToItem($items, $itemName);
            }
            return $items;
        }
    }
    
    echo "Хотите указать количество товара? (y/n)\n> ";
    $answer = trim(fgets(STDIN));
    
    if (strtolower($answer) === 'y') {
        $quantity = getItemQuantityInput();
        $items[] = createItem($itemName, $quantity);
        echo "Товар '{$itemName}' в количестве {$quantity} шт. добавлен в список." . PHP_EOL;
    } else {
        $items[] = createItem($itemName);
        echo "Товар '{$itemName}' добавлен в список." . PHP_EOL;
    }
    
    return $items;
}

//Удаляет товар из списка покупок
function deleteItem(array $items): array
{
    $index = getItemIndex($items, "удалить");
    
    if ($index === null) {
        return $items;
    }
    
    $itemName = getItemName($items[$index]);
    array_splice($items, $index, 1);
    echo "Товар '{$itemName}' удален из списка." . PHP_EOL;
    
    return $items;
}

//Изменяет название товара
function editItem(array $items): array
{
    $index = getItemIndex($items, "изменить");
    
    if ($index === null) {
        return $items;
    }
    
    $oldName = getItemName($items[$index]);
    $newName = getItemNameInput("Введите новое название для товара '{$oldName}': \n> ");
    
    // Проверяем, нет ли уже товара с таким названием
    foreach ($items as $existingItem) {
        if (getItemName($existingItem) === $newName && $existingItem !== $items[$index]) {
            echo "Товар с названием '{$newName}' уже существует в списке." . PHP_EOL;
            return $items;
        }
    }
    
    $items[$index]['name'] = $newName;
    echo "Товар '{$oldName}' переименован в '{$newName}'." . PHP_EOL;
    
    return $items;
}

//Добавляет количество к существующему товару
function addQuantity(array $items): array
{
    $index = getItemIndex($items, "изменить количество");
    
    if ($index === null) {
        return $items;
    }
    
    $item = $items[$index];
    $itemName = getItemName($item);
    $currentQuantity = getItemQuantity($item);
    
    echo "Текущее количество товара '{$itemName}': {$currentQuantity} шт." . PHP_EOL;
    
    echo "Выберите действие:\n1. Установить новое количество\n2. Добавить к текущему количеству\n> ";
    $action = trim(fgets(STDIN));
    
    if ($action === '1') {
        $newQuantity = getItemQuantityInput();
        $items[$index]['quantity'] = $newQuantity;
        echo "Количество товара '{$itemName}' установлено в {$newQuantity} шт." . PHP_EOL;
    } elseif ($action === '2') {
        $addQuantity = getItemQuantityInput();
        $items[$index]['quantity'] += $addQuantity;
        $newQuantity = $items[$index]['quantity'];
        echo "К товару '{$itemName}' добавлено {$addQuantity} шт. Теперь всего {$newQuantity} шт." . PHP_EOL;
    } else {
        echo "Неверное действие." . PHP_EOL;
    }
    
    return $items;
}

//Добавляет количество к товару по имени (вспомогательная функция)
function addQuantityToItem(array $items, string $itemName): array
{
    foreach ($items as $index => $item) {
        if (getItemName($item) === $itemName) {
            $currentQuantity = getItemQuantity($item);
            echo "Текущее количество товара '{$itemName}': {$currentQuantity} шт." . PHP_EOL;
            echo "Сколько добавить?\n> ";
            $addQuantity = getItemQuantityInput();
            $items[$index]['quantity'] += $addQuantity;
            $newQuantity = $items[$index]['quantity'];
            echo "К товару '{$itemName}' добавлено {$addQuantity} шт. Теперь всего {$newQuantity} шт." . PHP_EOL;
            return $items;
        }
    }
    
    return $items;
}

//Отображает список покупок и ожидает подтверждения пользователя
function printItems(array $items): void
{
    displayShoppingList($items);
    $totalItems = 0;
    foreach ($items as $item) {
        $totalItems += getItemQuantity($item);
    }
    echo 'Всего позиций: ' . count($items) . ', товаров: ' . $totalItems . ' шт.' . PHP_EOL;
    echo 'Нажмите enter для продолжения';
    fgets(STDIN);
}

//Обрабатывает выбранную операцию
function handleOperation(int $operationNumber, array $items): array
{
    echo 'Выбрана операция: ' . getOperations()[$operationNumber] . PHP_EOL;

    switch ($operationNumber) {
        case OPERATION_ADD:
            return addItem($items);
            
        case OPERATION_DELETE:
            return deleteItem($items);
            
        case OPERATION_EDIT:
            return editItem($items);
            
        case OPERATION_ADD_QUANTITY:
            return addQuantity($items);
            
        case OPERATION_PRINT:
            printItems($items);
            break;
            
        case OPERATION_EXIT:
            echo 'Программа завершена' . PHP_EOL;
            break;
    }

    return $items;
}

//Основная функция программы
function main(): void
{
    $items = [];

    do {
        system('clear');
        // system('cls'); // для Windows

        $operationNumber = -1;
        
        do {
            displayInterface($items);
            $operationNumber = getOperationNumber();

            if (!isValidOperation($operationNumber)) {
                system('clear');
                echo '!!! Неизвестный номер операции, повторите попытку.' . PHP_EOL;
            }
        } while (!isValidOperation($operationNumber));

        $items = handleOperation($operationNumber, $items);

        if ($operationNumber !== OPERATION_EXIT) {
            echo "\n ----- \n";
        }
    } while ($operationNumber !== OPERATION_EXIT);
}

// Запуск программы
main();
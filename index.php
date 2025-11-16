<?php

/**
 * Локалізує та форматує дату у зручний для читання український формат.
 *
 * @param string $dateString Вхідний рядок дати Y-m-d (наприклад, "2025-11-15").
 * @param string $inputFormat Формат вхідного рядка дати (наприклад, 'd-m-Y').
 * @param string $outputPattern Бажаний шаблон виводу (наприклад, 'd LLLL yyyy' для "15 листопада 2025").
 * @param string $locale Локаль для форматування ('uk_UA' за замовчуванням).
 * @return string Повертає локалізований рядок дати або повідомлення про помилку.
 */
function localizeDate(
    string $dateString,
    string $inputFormat = 'Y-m-d',
    string $outputPattern = 'd MMMM yyyy',
    string $locale = 'uk_UA'
): string {
    // 1. Перевірка наявності розширення Intl
    if (!extension_loaded('intl')) {
        return "Помилка: Необхідне розширення 'intl' не завантажено.";
    }

    // 2. Створення об'єкта DateTime
    $dateObject = DateTime::createFromFormat($inputFormat, $dateString);

    if ($dateObject === false) {
        // Обробка помилки при невірному вхідному форматі
        $errors = DateTime::getLastErrors();
        return "Помилка форматування дати: " . implode(', ', $errors['errors']);
    }

    // 3. Створення форматера
    $formatter = new IntlDateFormatter(
        $locale,
        IntlDateFormatter::NONE, // Не використовуємо стандартні формати дати/часу
        IntlDateFormatter::NONE
    );

    // 4. Встановлення бажаного шаблону виводу
    $formatter->setPattern($outputPattern);

    // 5. Форматування
    return $formatter->format($dateObject);
}

// --- Приклади використання ---

$inputDate = "2025-11-15";

## Приклад 1: Ваш бажаний формат ("15 листопад 2025")

$result1 = localizeDate(
    $inputDate, 
    'Y-m-d', 
    'd MMMM yyyy'
); 
// Використання 'MMMM' у називному відмінку ("листопад")

echo "Формат 'd MMMM yyyy': **" . $result1 . "**\n";
// Вивід: 15 листопад 2025

// ---------------------------

#№ Приклад 2: Граматично правильніший формат ("15 листопада 2025")

$result2 = localizeDate(
    $inputDate, 
    'Y-m-d', 
    'd LLLL yyyy'
);
// Використання 'LLLL' для родового відмінку ("листопада")

echo "Формат 'd LLLL yyyy': **" . $result2 . "**\n";
// Вивід: 15 листопада 2025

?>
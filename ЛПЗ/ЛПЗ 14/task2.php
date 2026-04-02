<?php
$letters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
$numbers = '0123456789';
$all_chars = $letters . $numbers;

echo "🔐 ГЕНЕРАТОР НАДЕЖНЫХ ПАРОЛЕЙ\n";
echo "==============================\n";

for ($i = 1; $i <= 5; $i++) {
    $password = '';
    $digit_count = 0;

    // Генерируем пароль из 8 символов
    for ($j = 0; $j < 8; $j++) {
        $random_index = rand(0, strlen($all_chars) - 1);
        $char = $all_chars[$random_index];
        $password .= $char;
        if (is_numeric($char)) {
            $digit_count++;
        }
    }

    // Доп. задание: гарантируем минимум 2 цифры
    while ($digit_count < 2) {
        $replace_pos = rand(0, 7);
        $digit = $numbers[rand(0, strlen($numbers) - 1)];
        if (!is_numeric($password[$replace_pos])) {
            $password[$replace_pos] = $digit;
            $digit_count++;
        }
    }

    echo "Пароль $i: $password\n";
}

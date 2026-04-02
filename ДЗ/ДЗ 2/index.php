<?php
echo "=== №11 ===\n";
$days = 1;
$hours = $days * 24;
$minutes = $hours * 60;
$seconds = $minutes * 60;
echo "Секунд в сутках: " . $seconds . "\n\n";

echo "=== №12 ===\n";
echo 1.2 + 1.3;
echo "\n\n";

echo "=== №13 ===\n";
$str = 'abc';
echo "Последний символ строки 'abc': " . $str[strlen($str) - 1] . "\n\n";

echo "=== №14 ===\n";
$num = (string) 123;
$sum = $num[0] + $num[1] + $num[2];
echo "Сумма цифр числа 123: " . $sum . "\n\n";

echo "=== №15 ===\n";
$a = 123;
$b = 456;
$s = $a + $b;
echo "Сумма чисел 123 и 456: " . $s . "\n\n";

echo "=== №16 ===\n";
$num1 = (float) '2.5';
$num2 = (float) '3.5';
echo "Сумма дробей 2.5 и 3.5: " . ($num1 + $num2);
echo "\n";
?>
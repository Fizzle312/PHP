<?php
function getDivisors($n) {
    $divisors = [];
    for ($i = 1; $i <= $n; $i++) {
        if ($n % $i == 0) {
            $divisors[] = $i;
        }
    }
    return $divisors;
}

function getCommonDivisors($a, $b) {
    $result = [];
    $divisorsA = getDivisors($a);
    $divisorsB = getDivisors($b);
    foreach ($divisorsA as $d) {
        if (in_array($d, $divisorsB)) {
            $result[] = $d;
        }
    }
    return $result;
}

function digitSum($n) {
    $sum = 0;
    $n = (string)$n;
    for ($i = 0; $i < strlen($n); $i++) {
        $sum += $n[$i];
    }
    return $sum;
}

function currentDayOfWeek() {
    $days = ['Воскресенье', 'Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота'];
    $index = date('w');
    return $days[$index];
}

function dayOfWeekByDate($date) {
    $days = ['Воскресенье', 'Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота'];
    $index = date('w', strtotime($date));
    return $days[$index];
}

function secondsToDays($seconds) {
    return floor($seconds / 86400);
}

function isLeapYear($year) {
    if ($year % 400 == 0) {
        return true;
    } elseif ($year % 100 == 0) {
        return false;
    } elseif ($year % 4 == 0) {
        return true;
    } else {
        return false;
    }
}

function isPrime($n) {
    if ($n < 2) {
        return false;
    }
    for ($i = 2; $i < $n; $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }
    return true;
}

print_r(getDivisors(12));
print_r(getCommonDivisors(12, 18));
echo digitSum(12345) . "\n";
echo currentDayOfWeek() . "\n";
echo dayOfWeekByDate('2026-03-30') . "\n";
echo secondsToDays(90000) . "\n";
var_dump(isLeapYear(2024));
var_dump(isPrime(17));

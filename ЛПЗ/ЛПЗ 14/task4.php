<?php
function rollDice() {
    return rand(1, 6);
}

$player1_wins = 0;
$player2_wins = 0;
$draws = 0;
$player1_total = 0;
$player2_total = 0;
$max_score = 0;
$max_player = '';
$max_round = 0;

echo "🎲 ИГРА В КОСТИ\n";
echo "10 раундов\n";
echo "=============\n\n";

for ($round = 1; $round <= 10; $round++) {
    $p1a = rollDice();
    $p1b = rollDice();
    $p2a = rollDice();
    $p2b = rollDice();

    $p1_score = $p1a + $p1b;
    $p2_score = $p2a + $p2b;

    $player1_total += $p1_score;
    $player2_total += $p2_score;

    // Отслеживаем максимальный бросок
    if ($p1_score > $max_score) {
        $max_score = $p1_score;
        $max_player = 'Игрок 1';
        $max_round = $round;
    }
    if ($p2_score > $max_score) {
        $max_score = $p2_score;
        $max_player = 'Игрок 2';
        $max_round = $round;
    }

    if ($p1_score > $p2_score) {
        $result = '→ Победил Игрок 1';
        $player1_wins++;
    } elseif ($p2_score > $p1_score) {
        $result = '→ Победил Игрок 2';
        $player2_wins++;
    } else {
        $result = '→ НИЧЬЯ';
        $draws++;
    }

    echo "Раунд $round: Игрок 1 [$p1a+$p1b=$p1_score] vs Игрок 2 [$p2a+$p2b=$p2_score] $result\n";
}

$avg1 = round($player1_total / 10, 1);
$avg2 = round($player2_total / 10, 1);

echo "\n📊 СТАТИСТИКА\n";
echo "Побед: Игрок 1 - $player1_wins, Игрок 2 - $player2_wins, Ничьи - $draws\n";
echo "Средний результат: Игрок 1 - $avg1, Игрок 2 - $avg2\n";
echo "Максимальный бросок: $max_score ($max_player, раунд $max_round)\n";

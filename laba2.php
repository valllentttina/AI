<?php
// глубина 7, ширина 3, от -100 до 100

$depth = 10;
$width = 3;
$nodes = 0;


mt_srand(42);
$leaves = [];
$count = pow($width, $depth);
for ($i = 0; $i < $count; $i++) {
    $leaves[] = mt_rand(-100, 100);
}


function minimax($level, $index, $isMax, $reverse)
{
    global $depth, $width, $leaves, $nodes;
    $nodes++;

    if ($level == $depth) {
        return $leaves[$index];
    }

    if ($isMax) { $best = -INF; } else { $best = INF; }

    for ($k = 0; $k < $width; $k++) {
        if ($reverse) { $child = $width - 1 - $k; } else { $child = $k; }
        $value = minimax($level + 1, $index * $width + $child, !$isMax, $reverse);

        if ($isMax) {
            if ($value > $best) { $best = $value; }
        } else {
            if ($value < $best) { $best = $value; }
        }
    }
    return $best;
}


function alphabeta($level, $index, $isMax, $alpha, $beta, $reverse)
{
    global $depth, $width, $leaves, $nodes;
    $nodes++;

    if ($level == $depth) {
        return $leaves[$index];
    }

    if ($isMax) { $best = -INF; } else { $best = INF; }

    for ($k = 0; $k < $width; $k++) {
        if ($reverse) { $child = $width - 1 - $k; } else { $child = $k; }
        $value = alphabeta($level + 1, $index * $width + $child, !$isMax, $alpha, $beta, $reverse);

        if ($isMax) {
            if ($value > $best) { $best = $value; }
            if ($best > $alpha) { $alpha = $best; }
        } else {
            if ($value < $best) { $best = $value; }
            if ($best < $beta) { $beta = $best; }
        }

        if ($beta <= $alpha) {
            break;
        }
    }
    return $best;
}


function run($title, $useAlphaBeta, $reverse)
{
    global $nodes;
    $repeats = 20;

    $start = microtime(true);
    for ($r = 0; $r < $repeats; $r++) {
        $nodes = 0;
        if ($useAlphaBeta) {
            $result = alphabeta(0, 0, true, -INF, INF, $reverse);
        } else {
            $result = minimax(0, 0, true, $reverse);
        }
    }
    $ms = (microtime(true) - $start) * 1000 / $repeats;

    echo $title . ": koreni = " . $result
        . ", uzlov = " . $nodes
        . ", time = " . round($ms, 3)
    . "\n";
}

run("Minimax straight      ", false, false);
run("Inverse     ", false, true);
run("Alpha-Beta straight     ", true, false);
run("Inverse AB    ", true, true);
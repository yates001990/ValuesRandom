<?php
// Part 1: Coin Toss Simulator (100 tosses)
echo "Part 1: Coin Toss Results (100 Flips)\n";
$heads = 0;
$tails = 0;

for ($i = 1; $i <= 100; $i++) {
    if (rand(1, 2) == 1) {
        $heads++;
    } else {
        $tails++;
    }
}
echo "Heads: " . $heads . "\n";
echo "Tails: " . $tails . "\n\n";

// Part 2: Random Range Generator
echo "Part 2: Random Value Ranges\n";
echo "1 to 27: " . rand(1, 27) . "\n";
echo "1 to 178: " . rand(1, 178) . "\n";
echo "1 to 600: " . rand(1, 600) . "\n";
?>

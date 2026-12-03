<?php

/* part 1 */ 

$input_file = file_get_contents("inputs/input_1.txt");
$array = explode("\n", trim($input_file));

$counts = array_count_values($array);
arsort($counts);

foreach (array_slice($counts, 0, 3, true) as $number => $count) {
    echo "$number: $count\n";
}

$top3 = array_slice(array_keys($counts), 0, 3);

echo array_product($top3);


/** part 2 */

$low3 = array_slice(array_keys($counts), -3);
echo "\n";
echo array_product($low3);

<?php
$array = [1, 2, 3, 1, 4, 4, 6, 5, 5, 5, 5];
$result = singleNumber($array);

function singleNumber($nums)
{
    $counts = array_count_values($nums);
    $result = [];

    foreach ($counts as $value => $count) {
        if ($count === 2) {
            $result[] = $value;
        }
    }

    return $result;
}

foreach ($result as $value) {
    echo $value . PHP_EOL;
}
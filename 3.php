<?php


if ($argc != 2) {
    echo "Usage: php script.php <month>\n";
    exit(1);
}

$month = (int)$argv[1];

if ($month < 1 || $month > 12) {
    echo "Invalid month\n";
    exit(1);
}

$days = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

echo $days[$month - 1] . "\n";

?>

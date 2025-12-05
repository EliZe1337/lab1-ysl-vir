<?php


if ($argc != 4) {
    echo "Usage: php script.php <num1> <num2> <num3>\n";
    exit(1);
}


$a = (int)$argv[1];
$b = (int)$argv[2];
$c = (int)$argv[3];

if (2 * $b == $a + $c) {
    echo "Yes\n";
} else {
    echo "No\n";
}

?>

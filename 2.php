<?php


if ($argc != 4) {
    echo "Usage: php script.php <side1> <side2> <side3>\n";
    exit(1);
}

$a = (float)$argv[1];
$b = (float)$argv[2];
$c = (float)$argv[3];

if ($a <= 0 || $b <= 0 || $c <= 0) {
    echo "Not a triangle\n";
    exit(0);
}

if ($a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
    echo "Not a triangle\n";
    exit(0);
}

if ($a == $b && $b == $c) {
    echo "Equilateral\n";
} elseif ($a == $b || $a == $c || $b == $c) {
    echo "Isosceles\n";
} else {
    echo "Scalene\n";
}

?>

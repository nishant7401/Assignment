<?php

$number = 48;

if ($number >=1 && $number <= 100 && $number % 2 == 0) {
echo"$number is between 1 and 100 and is an even number.";
}

elseif ($number < 1 || $number > 100) {
    echo "$number is not between 1 and 100.";
}

elseif (!($number % 2 == 0)) {
    echo "$number is between 1 and 100 but is not an evem number.";
}


?>
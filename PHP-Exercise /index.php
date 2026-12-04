<?php

$num1 = 100;
$num2 = 100;

$division = null;
if ($num2 != 0) {
    $division = $num1 / $num2;
}

$results = [
    "Addition" => $num1 + $num2,
    "Subtraction" => $num1 - $num2,
    "Multiplication" => $num1 * $num2,
    "Division" => $division
];

echo "Output:<br>";

foreach ($results as $name => $answer) {
    if ($answer === null) {
        echo "$name: Cannot divide by zero.<br>";
        continue;
    }

    if (!is_int($answer)) {
        $oddEven = "Not an integer";
    } elseif ($answer == 0) {
        $oddEven = "Zero";
    } elseif ($answer % 2 == 0) {
        $oddEven = "Even";
    } else {
        $oddEven = "Odd";
    }

    $prime = "Prime";
    if (!is_int($answer) || $answer < 2) {
        $prime = "Not Prime";
    } else {
        for ($i = 2; $i < $answer; $i++) {
            if ($answer % $i == 0) {
                $prime = "Not Prime";
                break;
            }
        }
    }

    echo "$name: $answer - $oddEven - $prime<br>";
}

?>
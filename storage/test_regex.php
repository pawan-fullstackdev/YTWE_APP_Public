<?php

function testRegex($pattern, $value) {
    return preg_match($pattern, $value) ? "MATCH" : "FAIL";
}

$namePattern = '/^[\pL\s.-]+$/u';
$phonePattern = '/^\+?[\d\s-]{7,15}$/';

$names = ["John Doe", "Jane-Doe", "St. John", "Mary Jane"];
$phones = ["+919876543210", "9876543210", "+1 123-456-7890", "123 4567890"];

echo "Testing Name Regex: $namePattern\n";
foreach ($names as $name) {
    echo "  $name: " . testRegex($namePattern, $name) . "\n";
}

echo "\nTesting Phone Regex: $phonePattern\n";
foreach ($phones as $phone) {
    echo "  $phone: " . testRegex($phonePattern, $phone) . "\n";
}

<?php
// Auto Cache Clear Script
// Upload this file to: /home/u912212881/domains/yoga.enginerds.in/public_html/clear-cache.php

header('Content-Type: text/plain');

echo "Clearing Laravel Cache...\n\n";

$commands = [
    'php artisan route:clear',
    'php artisan cache:clear',
    'php artisan config:clear',
    'php artisan view:clear',
];

foreach ($commands as $cmd) {
    echo "Running: $cmd\n";
    $output = shell_exec($cmd . ' 2>&1');
    echo $output . "\n";
}

echo "\nCache cleared successfully!\n";
echo "You can delete this file now for security.\n";

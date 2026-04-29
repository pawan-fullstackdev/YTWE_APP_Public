<?php
/**
 * Emergency Artisan Command Runner
 * Access: https://yoga.enginerds.in/run-artisan.php
 * 
 * SECURITY WARNING: Delete this file after use!
 */

// Prevent unauthorized access
$secret_key = 'yoga2024'; // Change this to something secure
if (!isset($_GET['key']) || $_GET['key'] !== $secret_key) {
    die('Unauthorized access');
}

header('Content-Type: text/plain');

echo "=== Running Laravel Artisan Commands ===\n\n";

// Change to Laravel root directory
chdir(__DIR__ . '/..');

$commands = [
    'config:clear',
    'cache:clear',
    'route:clear',
    'view:clear',
    'optimize:clear',
    'config:cache',
    'route:cache',
    'optimize',
];

foreach ($commands as $command) {
    echo "Running: php artisan $command\n";
    echo "----------------------------------------\n";
    
    $output = [];
    $return_var = 0;
    exec("php artisan $command 2>&1", $output, $return_var);
    
    echo implode("\n", $output) . "\n";
    echo "Status: " . ($return_var === 0 ? "✓ Success" : "✗ Failed") . "\n\n";
}

echo "\n=== Listing API Routes ===\n";
echo "----------------------------------------\n";
exec("php artisan route:list --path=api 2>&1", $output);
echo implode("\n", $output) . "\n";

echo "\n=== DONE! ===\n";
echo "Now test: https://yoga.enginerds.in/api/login\n";
echo "\n⚠️ IMPORTANT: Delete this file (run-artisan.php) after use for security!\n";

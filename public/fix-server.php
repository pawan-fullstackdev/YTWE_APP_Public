<?php
/**
 * Laravel Server Fix Script
 * Upload this file to: /home/u757590993/domains/enginerds.in/public_html/yoga/public/
 * Access: https://yoga.enginerds.in/fix-server.php?action=fix
 * 
 * DELETE THIS FILE AFTER USE!
 */

header('Content-Type: text/html; charset=utf-8');

// Simple password protection
$password = 'yoga2024';
$action = $_GET['action'] ?? '';
$pass = $_GET['pass'] ?? '';

if ($pass !== $password) {
    die('
    <!DOCTYPE html>
    <html>
    <head>
        <title>Laravel Server Fix</title>
        <style>
            body { font-family: Arial; max-width: 800px; margin: 50px auto; padding: 20px; }
            .box { background: #f5f5f5; padding: 20px; border-radius: 8px; margin: 20px 0; }
            .success { background: #d4edda; color: #155724; }
            .error { background: #f8d7da; color: #721c24; }
            .info { background: #d1ecf1; color: #0c5460; }
            pre { background: #fff; padding: 15px; border-radius: 4px; overflow-x: auto; }
            .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; margin: 5px; }
            .btn:hover { background: #0056b3; }
        </style>
    </head>
    <body>
        <h1>🔧 Laravel Server Fix Tool</h1>
        <div class="box info">
            <h3>Instructions:</h3>
            <ol>
                <li>Click the button below to fix your Laravel installation</li>
                <li>Wait for all commands to complete</li>
                <li>Test your API at: <code>https://yoga.enginerds.in/api/login</code></li>
                <li><strong>Delete this file after use!</strong></li>
            </ol>
        </div>
        <a href="?action=fix&pass=yoga2024" class="btn">🚀 Fix Laravel Now</a>
        <a href="?action=test&pass=yoga2024" class="btn">🧪 Test API Routes</a>
        <a href="?action=info&pass=yoga2024" class="btn">ℹ️ Server Info</a>
    </body>
    </html>
    ');
}

echo '<!DOCTYPE html>
<html>
<head>
    <title>Laravel Server Fix - Running</title>
    <style>
        body { font-family: Arial; max-width: 900px; margin: 50px auto; padding: 20px; background: #f8f9fa; }
        .box { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .info { background: #d1ecf1; color: #0c5460; border-left: 4px solid #17a2b8; }
        .warning { background: #fff3cd; color: #856404; border-left: 4px solid #ffc107; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; border: 1px solid #dee2e6; }
        h2 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .command { background: #e9ecef; padding: 8px 12px; border-radius: 4px; margin: 10px 0; font-family: monospace; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; margin: 5px; }
    </style>
</head>
<body>';

// Change to Laravel root
chdir(__DIR__ . '/..');
$laravelRoot = getcwd();

if ($action === 'info') {
    echo '<h1>📊 Server Information</h1>';
    echo '<div class="box info">';
    echo '<h3>Server Details:</h3>';
    echo '<pre>';
    echo "PHP Version: " . phpversion() . "\n";
    echo "Laravel Root: " . $laravelRoot . "\n";
    echo "Public Path: " . __DIR__ . "\n";
    echo "Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Not set') . "\n";
    echo "Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "\n";
    echo "\nPHP Extensions:\n";
    echo "- PDO: " . (extension_loaded('pdo') ? '✓' : '✗') . "\n";
    echo "- MySQL: " . (extension_loaded('pdo_mysql') ? '✓' : '✗') . "\n";
    echo "- OpenSSL: " . (extension_loaded('openssl') ? '✓' : '✗') . "\n";
    echo "- Mbstring: " . (extension_loaded('mbstring') ? '✓' : '✗') . "\n";
    echo "- JSON: " . (extension_loaded('json') ? '✓' : '✗') . "\n";
    echo '</pre>';
    echo '</div>';
    
} elseif ($action === 'test') {
    echo '<h1>🧪 Testing API Routes</h1>';
    
    // Test if Laravel loads
    echo '<div class="box">';
    echo '<h3>Loading Laravel...</h3>';
    try {
        require __DIR__.'/../vendor/autoload.php';
        $app = require_once __DIR__.'/../bootstrap/app.php';
        echo '<div class="success">✓ Laravel loaded successfully!</div>';
        echo '<pre>';
        echo "Laravel Version: " . app()->version() . "\n";
        echo "Environment: " . app()->environment() . "\n";
        echo "App URL: " . config('app.url') . "\n";
        echo '</pre>';
    } catch (Exception $e) {
        echo '<div class="error">✗ Failed to load Laravel: ' . $e->getMessage() . '</div>';
    }
    echo '</div>';
    
    // List routes
    echo '<div class="box">';
    echo '<h3>API Routes:</h3>';
    echo '<div class="command">php artisan route:list --path=api</div>';
    echo '<pre>';
    exec('php artisan route:list --path=api 2>&1', $output);
    echo implode("\n", $output);
    echo '</pre>';
    echo '</div>';
    
} elseif ($action === 'fix') {
    echo '<h1>🔧 Fixing Laravel Installation</h1>';
    
    $commands = [
        'config:clear' => 'Clear configuration cache',
        'cache:clear' => 'Clear application cache',
        'route:clear' => 'Clear route cache',
        'view:clear' => 'Clear compiled views',
        'optimize:clear' => 'Clear all cached files',
    ];
    
    foreach ($commands as $command => $description) {
        echo '<div class="box">';
        echo '<h3>' . $description . '</h3>';
        echo '<div class="command">php artisan ' . $command . '</div>';
        
        $output = [];
        $return_var = 0;
        exec("php artisan $command 2>&1", $output, $return_var);
        
        if ($return_var === 0) {
            echo '<div class="success">✓ Success</div>';
        } else {
            echo '<div class="error">✗ Failed</div>';
        }
        
        if (!empty($output)) {
            echo '<pre>' . implode("\n", $output) . '</pre>';
        }
        echo '</div>';
    }
    
    // Now cache again
    echo '<h2 style="margin-top: 30px;">Rebuilding Caches...</h2>';
    
    $cacheCommands = [
        'config:cache' => 'Cache configuration',
        'route:cache' => 'Cache routes',
    ];
    
    foreach ($cacheCommands as $command => $description) {
        echo '<div class="box">';
        echo '<h3>' . $description . '</h3>';
        echo '<div class="command">php artisan ' . $command . '</div>';
        
        $output = [];
        $return_var = 0;
        exec("php artisan $command 2>&1", $output, $return_var);
        
        if ($return_var === 0) {
            echo '<div class="success">✓ Success</div>';
        } else {
            echo '<div class="error">✗ Failed (This is OK if .env has issues)</div>';
        }
        
        if (!empty($output)) {
            echo '<pre>' . implode("\n", $output) . '</pre>';
        }
        echo '</div>';
    }
    
    // Final test
    echo '<div class="box success">';
    echo '<h2>✅ All Commands Completed!</h2>';
    echo '<h3>Next Steps:</h3>';
    echo '<ol>';
    echo '<li>Test your API: <a href="https://yoga.enginerds.in/api/login" target="_blank">https://yoga.enginerds.in/api/login</a></li>';
    echo '<li>You should see "405 Method Not Allowed" or a JSON response (NOT 404)</li>';
    echo '<li><strong>Delete this file (fix-server.php) for security!</strong></li>';
    echo '</ol>';
    echo '</div>';
}

echo '<div class="box warning">';
echo '<h3>⚠️ Security Warning</h3>';
echo '<p><strong>DELETE THIS FILE AFTER USE!</strong></p>';
echo '<p>This file should not remain on your production server.</p>';
echo '</div>';

echo '<p style="text-align: center; color: #666; margin-top: 40px;">';
echo '<a href="?action=fix&pass=yoga2024" class="btn">🔧 Fix Again</a> ';
echo '<a href="?action=test&pass=yoga2024" class="btn">🧪 Test Routes</a> ';
echo '<a href="?action=info&pass=yoga2024" class="btn">ℹ️ Server Info</a>';
echo '</p>';

echo '</body></html>';

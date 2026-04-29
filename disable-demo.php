<?php
/**
 * Disable Demo Mode Script
 * 
 * Upload this file to your public directory on the live server
 * Visit: https://yoga.enginerds.in/disable-demo.php
 * Then DELETE this file immediately after use!
 */

// Security: Set a password
$PASSWORD = "yoga2026"; // Change this to something secure

// Check password
if (!isset($_GET['password']) || $_GET['password'] !== $PASSWORD) {
    die('<h1>Access Denied</h1><p>Usage: disable-demo.php?password=YOUR_PASSWORD</p>');
}

echo "<h1>Disabling Demo Mode</h1>";
echo "<hr>";

// Path to .env file (adjust if needed)
$envPath = __DIR__ . '/../.env';

if (!file_exists($envPath)) {
    die("<p style='color:red;'>ERROR: .env file not found at: $envPath</p>");
}

echo "<p>Found .env file at: $envPath</p>";

// Read .env file
$envContent = file_get_contents($envPath);

// Check current demo mode status
if (strpos($envContent, 'DEMO_MODE=true') !== false) {
    echo "<p style='color:orange;'>Current status: DEMO_MODE=true (ENABLED)</p>";
    
    // Replace DEMO_MODE=true with DEMO_MODE=false
    $newContent = str_replace('DEMO_MODE=true', 'DEMO_MODE=false', $envContent);
    
    // Write back to file
    if (file_put_contents($envPath, $newContent)) {
        echo "<p style='color:green;'>✓ Successfully updated .env file</p>";
        echo "<p style='color:green;'>✓ DEMO_MODE is now set to false</p>";
    } else {
        die("<p style='color:red;'>ERROR: Could not write to .env file. Check file permissions.</p>");
    }
} elseif (strpos($envContent, 'DEMO_MODE=false') !== false) {
    echo "<p style='color:green;'>✓ DEMO_MODE is already set to false</p>";
} else {
    echo "<p style='color:orange;'>⚠ DEMO_MODE not found in .env file</p>";
    echo "<p>Adding DEMO_MODE=false to .env file...</p>";
    
    // Add DEMO_MODE=false to the end
    $newContent = $envContent . "\nDEMO_MODE=false\n";
    
    if (file_put_contents($envPath, $newContent)) {
        echo "<p style='color:green;'>✓ Successfully added DEMO_MODE=false to .env file</p>";
    } else {
        die("<p style='color:red;'>ERROR: Could not write to .env file. Check file permissions.</p>");
    }
}

echo "<hr>";
echo "<h2>Clearing Laravel Cache...</h2>";

// Change to project root directory
chdir(__DIR__ . '/..');

// Clear config cache
echo "<h3>1. Clearing config cache...</h3>";
$output = [];
exec('php artisan config:clear 2>&1', $output);
echo "<pre>" . implode("\n", $output) . "</pre>";

// Clear application cache
echo "<h3>2. Clearing application cache...</h3>";
$output = [];
exec('php artisan cache:clear 2>&1', $output);
echo "<pre>" . implode("\n", $output) . "</pre>";

// Clear view cache
echo "<h3>3. Clearing view cache...</h3>";
$output = [];
exec('php artisan view:clear 2>&1', $output);
echo "<pre>" . implode("\n", $output) . "</pre>";

// Rebuild config cache
echo "<h3>4. Rebuilding config cache...</h3>";
$output = [];
exec('php artisan config:cache 2>&1', $output);
echo "<pre>" . implode("\n", $output) . "</pre>";

echo "<hr>";
echo "<h2 style='color:green;'>✓ Demo Mode Disabled Successfully!</h2>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>DELETE THIS FILE IMMEDIATELY (disable-demo.php)</li>";
echo "<li>Clear your browser cache (Ctrl+Shift+Delete)</li>";
echo "<li>Go to: <a href='https://yoga.enginerds.in/admin/zoom-meetings'>Zoom Meetings</a></li>";
echo "<li>Verify that demo mode is disabled</li>";
echo "</ol>";

echo "<hr>";
echo "<p style='color:red;'><strong>SECURITY WARNING:</strong> Delete this file now!</p>";
echo "<form method='post' action='?password=$PASSWORD&delete=1'>";
echo "<button type='submit' style='background:red;color:white;padding:10px 20px;border:none;cursor:pointer;'>DELETE THIS FILE NOW</button>";
echo "</form>";

// Self-delete functionality
if (isset($_GET['delete']) && $_GET['delete'] == '1') {
    if (unlink(__FILE__)) {
        die("<h2 style='color:green;'>✓ File deleted successfully!</h2>");
    } else {
        die("<h2 style='color:red;'>ERROR: Could not delete file. Please delete manually.</h2>");
    }
}
?>

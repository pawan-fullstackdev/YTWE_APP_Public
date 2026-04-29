<?php
// Check if Laravel routes are accessible
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Try to load Laravel
require __DIR__.'/../vendor/autoload.php';

try {
    $app = require_once __DIR__.'/../bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    
    echo json_encode([
        'success' => true,
        'message' => 'Laravel is loaded successfully!',
        'laravel_version' => app()->version(),
        'environment' => app()->environment(),
        'app_url' => config('app.url'),
        'instructions' => [
            'step_1' => 'Laravel is working',
            'step_2' => 'Now test: https://yoga.enginerds.in/api/login',
            'step_3' => 'If API still shows 404, check server configuration',
        ]
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
    ]);
}

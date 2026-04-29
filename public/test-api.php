<?php
// Test file to check if PHP is working and paths are correct
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

echo json_encode([
    'success' => true,
    'message' => 'PHP is working!',
    'server_info' => [
        'php_version' => phpversion(),
        'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Not set',
        'script_filename' => $_SERVER['SCRIPT_FILENAME'] ?? 'Not set',
        'request_uri' => $_SERVER['REQUEST_URI'] ?? 'Not set',
        'laravel_public_path' => __DIR__,
        'laravel_base_path' => dirname(__DIR__),
    ],
    'test_url' => 'https://yoga.enginerds.in/test-api.php',
    'api_url_should_be' => 'https://yoga.enginerds.in/api/login',
]);

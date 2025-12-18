<?php
// config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'rfidsystem_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// API settings
define('API_KEY_REQUIRED', true);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
<?php
require_once 'config.php';
require_once 'response.php';

// Get the requested endpoint and method
$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];

$uri_parts = explode('/', trim($request_uri, '/'));
$endpoint = isset($uri_parts[2]) ? $uri_parts[2] : '';

$endpoint_file = __DIR__ . '/endpoints/' . $endpoint . '.php';

if (file_exists($endpoint_file)) {
    require_once $endpoint_file;
} else {
    Response::error('Endpoint not found', 404);
}
<?php
header('Content-Type: application/json');

$status = [
    'status' => 'online',
    'timestamp' => date('Y-m-d H:i:s'),
    'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
    'php_version' => phpversion(),
    'curl_enabled' => function_exists('curl_version'),
    'json_enabled' => function_exists('json_encode') && function_exists('json_decode'),
    'files' => [
        'apidata.json' => file_exists('apidata.json'),
        'brutal_bomber_ajax.php' => file_exists('brutal_bomber_ajax.php'),
        'config.php' => file_exists('config.php'),
        'index.php' => file_exists('index.php')
    ]
];

echo json_encode($status, JSON_PRETTY_PRINT);
?>
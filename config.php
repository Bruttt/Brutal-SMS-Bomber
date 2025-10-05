<?php
define('APP_NAME', 'BrutalBomber');
define('APP_VERSION', '2.0.0');
define('APP_AUTHOR', 'Bruttt');
define('MAX_SMS_COUNT', 200);
define('MIN_DELAY', 0.1);
define('MAX_DELAY', 10.0);
define('API_DATA_FILE', 'apidata.json');
define('API_TIMEOUT', 10);
define('PROXY_FILE', 'proxies.txt');
define('THEME_COLOR_PRIMARY', '#ff0000');
define('THEME_COLOR_SECONDARY', '#00ff00');
define('THEME_COLOR_BACKGROUND', '#0a0a0a');
define('ENABLE_LOGGING', false);
define('LOG_FILE', 'brutal_bomber.log');

function logMessage($message) {
    if (ENABLE_LOGGING) {
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents(LOG_FILE, "[$timestamp] $message\n", FILE_APPEND);
    }
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>
<?php
// includes/config.php

// Define base paths
define('ROOT_DIR', dirname(__DIR__));
define('INCLUDES_DIR', ROOT_DIR . '/includes');
define('CACHE_DIR', ROOT_DIR . '/cache');
define('LOGS_DIR', ROOT_DIR . '/logs');

// Load environment variables from .env
if (file_exists(ROOT_DIR . '/.env')) {
    $lines = file(ROOT_DIR . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        // Strip surrounding quotes if any
        if (preg_match('/^"([^"]*)"$/', $value, $matches) || preg_match('/^\'([^\']*)\'$/', $value, $matches)) {
            $value = $matches[1];
        }
        putenv("{$name}={$value}");
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }
}

// Fallback configuration if .env not loaded correctly
function get_env_var($key, $default = '') {
    $val = getenv($key);
    return $val !== false ? $val : $default;
}

define('API_KEY', get_env_var('API_KEY', '8d0f54c62010434782406a60095201bd'));
define('API_BASE_URL', get_env_var('API_BASE_URL', 'https://newsapi.org/v2/'));
define('SITE_NAME', get_env_var('SITE_NAME', 'NewsAPI Documentation'));
define('SITE_DESCRIPTION', get_env_var('SITE_DESCRIPTION', 'Curated news from top global sources'));
define('SITE_URL', get_env_var('SITE_URL', 'http://localhost:8000'));
define('ENVIRONMENT', get_env_var('ENVIRONMENT', 'development'));

if (ENVIRONMENT === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Ensure cache and log folders exist
if (!is_dir(CACHE_DIR)) {
    mkdir(CACHE_DIR, 0755, true);
}
if (!is_dir(LOGS_DIR)) {
    mkdir(LOGS_DIR, 0755, true);
}
?>

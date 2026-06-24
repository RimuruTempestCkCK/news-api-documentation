<?php
// includes/error-handler.php

function logError($message) {
    $logFile = LOGS_DIR . '/error.log';
    $timestamp = date('Y-m-d H:i:s');
    $formattedMessage = "[{$timestamp}] ERROR: {$message}" . PHP_EOL;
    file_put_contents($logFile, $formattedMessage, FILE_APPEND);
}

function logAPICall($endpoint, $params, $statusCode, $duration) {
    $logFile = LOGS_DIR . '/api-calls.log';
    $timestamp = date('Y-m-d H:i:s');
    $paramString = json_encode($params);
    $formattedMessage = "[{$timestamp}] ENDPOINT: {$endpoint} | PARAMS: {$paramString} | STATUS: {$statusCode} | DURATION: {$duration}ms" . PHP_EOL;
    file_put_contents($logFile, $formattedMessage, FILE_APPEND);
}

// Custom error handler
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    $message = "Error [{$errno}]: {$errstr} in {$errfile} on line {$errline}";
    logError($message);
    // Let standard PHP error handling continue if in development
    return ENVIRONMENT !== 'development';
});

// Custom exception handler
set_exception_handler(function($exception) {
    $message = "Exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine() . PHP_EOL . $exception->getTraceAsString();
    logError($message);
    if (ENVIRONMENT === 'development') {
        echo "<h1>An error occurred</h1><pre>" . htmlspecialchars($message) . "</pre>";
    } else {
        // Redirect to 404.php or show a graceful error page
        include_once ROOT_DIR . '/404.php';
        exit();
    }
});
?>

<?php
// api/fetch-articles.php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

$endpoint = $_GET['endpoint'] ?? 'everything';
$allowedEndpoints = ['everything', 'top-headlines'];
if (!in_array($endpoint, $allowedEndpoints)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'code' => 'parameterInvalid',
        'message' => 'Invalid endpoint parameter.'
    ]);
    exit();
}

$params = [];

// Map parameters from GET request
if (isset($_GET['q']) && $_GET['q'] !== '') $params['q'] = $_GET['q'];
if (isset($_GET['sources']) && $_GET['sources'] !== '') $params['sources'] = $_GET['sources'];
if (isset($_GET['pageSize']) && $_GET['pageSize'] !== '') $params['pageSize'] = (int)$_GET['pageSize'];
if (isset($_GET['page']) && $_GET['page'] !== '') $params['page'] = (int)$_GET['page'];

if ($endpoint === 'everything') {
    if (isset($_GET['from']) && $_GET['from'] !== '') $params['from'] = $_GET['from'];
    if (isset($_GET['to']) && $_GET['to'] !== '') $params['to'] = $_GET['to'];
    if (isset($_GET['sortBy']) && $_GET['sortBy'] !== '') $params['sortBy'] = $_GET['sortBy'];
    if (isset($_GET['domains']) && $_GET['domains'] !== '') $params['domains'] = $_GET['domains'];
}

if ($endpoint === 'top-headlines') {
    if (isset($_GET['country']) && $_GET['country'] !== '') $params['country'] = $_GET['country'];
    if (isset($_GET['category']) && $_GET['category'] !== '') $params['category'] = $_GET['category'];
}

$response = callNewsAPI($endpoint, $params);
echo json_encode($response);

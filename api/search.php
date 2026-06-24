<?php
// api/search.php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

$q = $_GET['q'] ?? '';
$page = isset($_GET['page']) && $_GET['page'] !== '' ? (int)$_GET['page'] : 1;
$pageSize = isset($_GET['pageSize']) && $_GET['pageSize'] !== '' ? (int)$_GET['pageSize'] : 20;
$sortBy = $_GET['sortBy'] ?? 'publishedAt';
$category = $_GET['category'] ?? '';

$params = [
    'page' => $page,
    'pageSize' => $pageSize
];

if (!empty($category)) {
    $params['category'] = $category;
    $response = callNewsAPI('top-headlines', $params);
} elseif (empty($q)) {
    // If no query, return some top headlines
    $params['category'] = 'technology';
    $response = callNewsAPI('top-headlines', $params);
} else {
    $params['q'] = $q;
    $params['sortBy'] = $sortBy;
    $response = callNewsAPI('everything', $params);
}

echo json_encode($response);

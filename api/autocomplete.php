<?php
// api/autocomplete.php
header('Content-Type: application/json');

$q = isset($_GET['q']) ? trim(strtolower($_GET['q'])) : '';

$suggestions = [
    'apple', 'tesla', 'technology', 'artificial intelligence', 'machine learning',
    'chatgpt', 'openai', 'google', 'microsoft', 'hardware', 'software',
    'vodafone', '5g', 'telecom', 'smart city', 'iot', 'robotics', 'cybercab',
    'startup', 'venture capital', 'business', 'stocks', 'economy'
];

$results = [];
if ($q !== '') {
    foreach ($suggestions as $suggestion) {
        if (strpos($suggestion, $q) !== false) {
            $results[] = [
                'text' => ucwords($suggestion),
                'value' => $suggestion
            ];
        }
    }
}

echo json_encode($results);

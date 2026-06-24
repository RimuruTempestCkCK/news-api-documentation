<?php
// includes/functions.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/cache.php';
require_once __DIR__ . '/error-handler.php';

/**
 * Call NewsAPI.org endpoint and return parsed JSON response
 */
function callNewsAPI($endpoint, $params = []) {
    $baseUrl = API_BASE_URL;
    $apiKey = API_KEY;
    
    // Ensure API Key is set
    $params['apiKey'] = $apiKey;
    
    // Create unique cache key based on URL and query params
    ksort($params);
    $cacheKey = $endpoint . '?' . http_build_query($params);
    
    $cache = new FileCache();
    $cachedData = $cache->get($cacheKey);
    if ($cachedData !== null) {
        return $cachedData;
    }
    
    $url = rtrim($baseUrl, '/') . '/' . ltrim($endpoint, '/') . '?' . http_build_query($params);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'NewsAPI-PHP-App/1.0');
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $startTime = microtime(true);
    $responseStr = curl_exec($ch);
    $endTime = microtime(true);
    
    $duration = round(($endTime - $startTime) * 1000); // ms
    
    if (curl_errno($ch)) {
        $errorMsg = curl_error($ch);
        logError("cURL Error for {$url}: {$errorMsg}");
        curl_close($ch);
        
        // Return fallback mock data instead of breaking
        return getMockResponse($endpoint, $params, "Network cURL error: " . $errorMsg);
    }
    
    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    logAPICall($endpoint, $params, $statusCode, $duration);
    
    $responseData = json_decode($responseStr, true);
    
    if ($statusCode === 200 && isset($responseData['status']) && $responseData['status'] === 'ok') {
        $cache->set($cacheKey, $responseData);
        return $responseData;
    } else {
        $message = isset($responseData['message']) ? $responseData['message'] : 'Unknown API error';
        $code = isset($responseData['code']) ? $responseData['code'] : 'apiError';
        logError("API Error {$statusCode} on {$endpoint}: [{$code}] {$message}");
        
        // Return mock fallback data and add a flag to denote it's mocked
        $mock = getMockResponse($endpoint, $params, "API Error [{$code}]: {$message}");
        return $mock;
    }
}

/**
 * Fetch articles wrapper matching the documentation guidelines
 */
function fetchNewsArticles($query = '', $from = '', $to = '', $sortBy = 'publishedAt', $pageSize = 20, $page = 1, $endpoint = 'everything', $additionalParams = []) {
    $params = array_merge([
        'pageSize' => $pageSize,
        'page' => $page
    ], $additionalParams);

    if (!empty($query)) {
        $params['q'] = $query;
    }

    if ($endpoint === 'everything') {
        if (!empty($from)) $params['from'] = $from;
        if (!empty($to)) $params['to'] = $to;
        if (!empty($sortBy)) $params['sortBy'] = $sortBy;
    }

    $response = callNewsAPI($endpoint, $params);
    if (isset($response['status']) && $response['status'] === 'ok' && isset($response['articles'])) {
        return $response['articles'];
    }
    
    return [];
}

/**
 * Helper to display relative time (e.g. 2 hours ago)
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    if (!$time) return 'recently';
    
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'just now';
    }
    
    $minutes = round($diff / 60);
    if ($minutes < 60) {
        return $minutes . ' ' . ($minutes == 1 ? 'minute' : 'minutes') . ' ago';
    }
    
    $hours = round($diff / 3600);
    if ($hours < 24) {
        return $hours . ' ' . ($hours == 1 ? 'hour' : 'hours') . ' ago';
    }
    
    $days = round($diff / 86400);
    if ($days < 30) {
        return $days . ' ' . ($days == 1 ? 'day' : 'days') . ' ago';
    }
    
    return date('M d, Y', $time);
}

/**
 * Get Mock Response data for fallback when API fails or rate-limited
 */
function getMockResponse($endpoint, $params, $reason = '') {
    $query = isset($params['q']) ? strtolower($params['q']) : '';
    $category = isset($params['category']) ? strtolower($params['category']) : '';
    $sources = isset($params['sources']) ? strtolower($params['sources']) : '';
    
    $mockArticles = [];
    
    // Determine category of news
    if (strpos($query, 'apple') !== false) {
        $mockArticles = getAppleMockArticles();
    } elseif (strpos($query, 'tesla') !== false) {
        $mockArticles = getTeslaMockArticles();
    } elseif (strpos($query, 'tech') !== false || $category === 'technology' || $sources === 'techcrunch') {
        $mockArticles = getTechMockArticles();
    } else {
        // General mock articles
        $mockArticles = array_merge(getAppleMockArticles(), getTeslaMockArticles(), getTechMockArticles());
        shuffle($mockArticles);
    }
    
    // Implement pagination slice
    $pageSize = isset($params['pageSize']) ? (int)$params['pageSize'] : 20;
    $page = isset($params['page']) ? (int)$params['page'] : 1;
    $offset = ($page - 1) * $pageSize;
    
    $slicedArticles = array_slice($mockArticles, $offset, $pageSize);
    
    return [
        'status' => 'ok',
        'is_mocked' => true,
        'mock_reason' => $reason,
        'totalResults' => count($mockArticles),
        'articles' => $slicedArticles
    ];
}

function getAppleMockArticles() {
    return [
        [
            'source' => ['id' => 'techcrunch', 'name' => 'TechCrunch'],
            'author' => 'Brian Heater',
            'title' => 'Apple Mengumumkan Chip Silicon M6 Generasi Berikutnya Berfokus pada AI Terintegrasi',
            'description' => 'Apple hari ini meluncurkan jajaran prosesor M6 baru yang dirancang khusus untuk operasi AI generatif pada perangkat dengan kecepatan hingga 100 triliun operasi per detik.',
            'url' => 'https://techcrunch.com/2026/06/apple-m6-chips-ai',
            'urlToImage' => 'https://images.unsplash.com/photo-1510519138101-570d1dca3d66?w=800&auto=format&fit=crop&q=60',
            'publishedAt' => date('c', strtotime('-2 hours')),
            'content' => 'Apple hari ini meluncurkan jajaran prosesor M6 baru...'
        ],
        [
            'source' => ['id' => 'the-verge', 'name' => 'The Verge'],
            'author' => 'Nilay Patel',
            'title' => 'Apple Vision Pro 2: Desain Lebih Ringan dan Harga Lebih Terjangkau Diperkenalkan',
            'description' => 'Kami mengulas headset komputasi spasial terbaru Apple yang menjawab masalah kenyamanan utama dan menurunkan harga masuk untuk menarik konsumen umum.',
            'url' => 'https://theverge.com/2026/06/apple-vision-pro-2-review',
            'urlToImage' => 'https://images.unsplash.com/photo-1608248597481-496100c80836?w=800&auto=format&fit=crop&q=60',
            'publishedAt' => date('c', strtotime('-1 day')),
            'content' => 'Kami mengulas headset komputasi spasial terbaru Apple...'
        ],
        [
            'source' => ['id' => 'bloomberg', 'name' => 'Bloomberg'],
            'author' => 'Mark Gurman',
            'title' => 'Apple Menjelajahi Robotika Rumah Otonom dalam Pencarian Produk Besar Berikutnya',
            'description' => 'Menyusul pembatalan proyek mobil listriknya, para insinyur Apple sedang menjajahi proyek robotika pribadi untuk otomatisasi dan bantuan rumah.',
            'url' => 'https://bloomberg.com/2026/06/apple-robotics-quest',
            'urlToImage' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=800&auto=format&fit=crop&q=60',
            'publishedAt' => date('c', strtotime('-3 days')),
            'content' => 'Menyusul pembatalan proyek mobil listriknya...'
        ]
    ];
}

function getTeslaMockArticles() {
    return [
        [
            'source' => ['id' => 'reuters', 'name' => 'Reuters'],
            'author' => 'Hyunjoo Jin',
            'title' => 'Tesla Meluncurkan Robotaxi Cybercab Sepenuhnya Otonom di Acara Hollywood',
            'description' => 'Elon Musk memamerkan Cybercab futuristik, menjanjikan biaya pemesanan kendaraan yang lebih rendah daripada tiket transportasi umum dan menargetkan produksi mulai tahun 2027.',
            'url' => 'https://reuters.com/2026/06/tesla-cybercab-robotaxi',
            'urlToImage' => 'https://images.unsplash.com/photo-1617788138017-80ad40651399?w=800&auto=format&fit=crop&q=60',
            'publishedAt' => date('c', strtotime('-5 hours')),
            'content' => 'Elon Musk memamerkan Cybercab futuristik...'
        ],
        [
            'source' => ['id' => 'wired', 'name' => 'Wired'],
            'author' => 'Aarian Marshall',
            'title' => 'Bagaimana Tesla Melatih Kembali Jaringan Sarafnya untuk FSD Level 4 di Eropa',
            'description' => 'Tesla menavigasi jalur regulasi Eropa yang kompleks dengan mengadaptasi sistem Full Self-Driving berbasis visi saja ke kebiasaan mengemudi dan tata letak jalan di Eropa.',
            'url' => 'https://wired.com/2026/06/tesla-fsd-europe',
            'urlToImage' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?w=800&auto=format&fit=crop&q=60',
            'publishedAt' => date('c', strtotime('-2 days')),
            'content' => 'Tesla menavigasi jalur regulasi Eropa yang kompleks...'
        ]
    ];
}

function getTechMockArticles() {
    return [
        [
            'source' => ['id' => 'techcrunch', 'name' => 'TechCrunch'],
            'author' => 'Alex Wilhelm',
            'title' => 'Aliran Masuk Modal Ventura Global Mencapai Puncak Pasca-2022 Dipimpin oleh Startup Perangkat Keras AI',
            'description' => 'Startup yang berspesialisasi dalam chip akselerator AI dan jaringan interkoneksi optik menarik putaran pendanaan bernilai miliaran dolar seiring melonjaknya permintaan komputasi.',
            'url' => 'https://techcrunch.com/2026/06/vc-inflow-reaches-peak',
            'urlToImage' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=800&auto=format&fit=crop&q=60',
            'publishedAt' => date('c', strtotime('-1 hour')),
            'content' => 'Startup yang berspesialisasi dalam chip akselerator AI...'
        ],
        [
            'source' => ['id' => 'engadget', 'name' => 'Engadget'],
            'author' => 'Cherlynn Low',
            'title' => 'Model Bahasa Sumber Terbuka Baru Menandingi Performa GPT-5 pada Tolok Ukur Logika',
            'description' => 'Konsorsium laboratorium akademis dan raksasa teknologi telah merilis "Llama-Open-5", model parameter 120B yang mengungguli model komersial dalam tugas penalaran.',
            'url' => 'https://engadget.com/2026/06/open-source-llama-5',
            'urlToImage' => 'https://images.unsplash.com/photo-1677442136019-21780efad99a?w=800&auto=format&fit=crop&q=60',
            'publishedAt' => date('c', strtotime('-6 hours')),
            'content' => 'Konsorsium laboratorium akademis dan raksasa teknologi...'
        ],
        [
            'source' => ['id' => 'techcrunch', 'name' => 'TechCrunch'],
            'author' => 'Manish Singh',
            'title' => 'Vodafone Meningkatkan Infrastruktur Smart City di Seluruh Eropa Menggunakan 5G SA dan IoT',
            'description' => 'Vodafone menerapkan jaringan 5G mandiri di 40 kota di Eropa untuk mendukung perutean lalu lintas real-time, logistik otonom, dan sistem pemantauan jaringan listrik.',
            'url' => 'https://techcrunch.com/2026/06/vodafone-smart-cities',
            'urlToImage' => 'https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?w=800&auto=format&fit=crop&q=60',
            'publishedAt' => date('c', strtotime('-12 hours')),
            'content' => 'Vodafone menerapkan jaringan 5G mandiri...'
        ]
    ];
}
?>

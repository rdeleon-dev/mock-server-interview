<?php
/**
 * Standalone mock API server for the interview task.
 * Simulates the system-settings endpoint without requiring Laravel.
 *
 * Run with: php -S localhost:8000 server.php
 *
 * System settings require a valid X-API-Key (see MOCK_API_KEY). /api/ping is open for health checks.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$MOCK_SETTINGS = require __DIR__ . '/mock_settings.php';

/** Expected key if MOCK_API_KEY env is not set (local dev). */
$expectedApiKey = getenv('MOCK_API_KEY') ?: 'dev-interview-key-mock';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
parse_str($query ?? '', $params);

// Route: GET /api/ping
if ($uri === '/api/ping') {
    echo json_encode(['status' => 'ok', 'timestamp' => date('c')]);
    exit;
}

// Route: GET /api/system-settings
if ($uri === '/api/system-settings') {
    $providedKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
    if ($providedKey === '' || !hash_equals($expectedApiKey, $providedKey)) {
        http_response_code(401);
        echo json_encode(['message' => 'Unauthorized']);
        exit;
    }

    $codes = $params['codes'] ?? null;
    $singleCode = $params['code'] ?? null;

    if ($singleCode && !is_array($codes)) {
        $codes = [$singleCode];
    }

    if (!is_array($codes) || empty($codes)) {
        http_response_code(400);
        echo json_encode(['message' => 'You must provide a code or codes[] query parameter.']);
        exit;
    }

    $codes = array_values(array_unique(array_filter(array_map('strval', $codes))));

    if (empty($codes)) {
        http_response_code(400);
        echo json_encode(['message' => 'No valid codes provided.']);
        exit;
    }

    $data = [];
    foreach ($codes as $code) {
        $data[$code] = $MOCK_SETTINGS[$code] ?? null;
    }

    echo json_encode(['data' => $data]);
    exit;
}

// 404 for other routes
http_response_code(404);
echo json_encode(['message' => 'Not found']);

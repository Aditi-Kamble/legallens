<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../backend/RuleEngine.php';

// ── RATE LIMITING ──────────────────────────────────────────
// Max 10 requests per IP per hour
define('RATE_LIMIT',    10);
define('RATE_WINDOW',   3600); // seconds

function checkRateLimit($db) {
    $ip        = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $now       = time();
    $windowStart = $now - RATE_WINDOW;

    // Create rate_limits table if not exists
    $db->query("CREATE TABLE IF NOT EXISTS rate_limits (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ip_address VARCHAR(45) NOT NULL,
        hit_time INT NOT NULL,
        INDEX idx_ip (ip_address),
        INDEX idx_time (hit_time)
    )");

    // Clean old entries
    $db->query("DELETE FROM rate_limits WHERE hit_time < $windowStart");

    // Count hits from this IP in window
    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM rate_limits WHERE ip_address = ? AND hit_time >= ?");
    $stmt->bind_param('si', $ip, $windowStart);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['cnt'];

    if ($count >= RATE_LIMIT) {
        return false; // Rate limit exceeded
    }

    // Log this request
    $stmt2 = $db->prepare("INSERT INTO rate_limits (ip_address, hit_time) VALUES (?, ?)");
    $stmt2->bind_param('si', $ip, $now);
    $stmt2->execute();

    return true;
}
// ───────────────────────────────────────────────────────────

$db = getDB();

// Check rate limit before anything else
if (!checkRateLimit($db)) {
    http_response_code(429);
    echo json_encode([
        'error'       => 'Rate limit exceeded',
        'message'     => 'Maximum ' . RATE_LIMIT . ' requests per hour allowed.',
        'retry_after' => RATE_WINDOW . ' seconds',
        'limit'       => RATE_LIMIT,
        'window'      => RATE_WINDOW . ' seconds'
    ]);
    exit;
}

// ── HANDLE REQUEST ─────────────────────────────────────────
$text    = '';
$docType = 'api-call';
$token   = 'api';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body    = json_decode(file_get_contents('php://input'), true);
    $text    = isset($body['text'])     ? trim($body['text'])     : '';
    $docType = isset($body['doc_type']) ? trim($body['doc_type']) : 'api-call';
    $token   = isset($body['token'])    ? trim($body['token'])    : 'api';
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $text = isset($_GET['text']) ? trim($_GET['text']) : '';
}

if (strlen($text) < 10) {
    http_response_code(400);
    echo json_encode(['error' => 'text parameter required (min 10 chars)']);
    exit;
}

$engine = new RuleEngine();
$result = $engine->analyse($text, $docType, $token);

// Add API metadata
$result['api_version'] = '1.0';
$result['timestamp']   = date('c');
$result['rate_limit']  = [
    'limit'     => RATE_LIMIT,
    'window'    => RATE_WINDOW . ' seconds',
    'info'      => 'Max ' . RATE_LIMIT . ' requests per hour per IP'
];

echo json_encode($result, JSON_PRETTY_PRINT);
?>
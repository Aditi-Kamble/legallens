<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/RuleEngine.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Only POST allowed']);
    exit;
}

$data    = json_decode(file_get_contents('php://input'), true);
$text    = isset($data['text'])     ? trim($data['text'])    : '';
$docType = isset($data['doc_type']) ? trim($data['doc_type']) : 'unknown';
$token   = isset($data['token'])    ? trim($data['token'])   : session_id();

if (strlen($text) < 20) {
    echo json_encode(['error' => 'Text too short to analyse']);
    exit;
}

$engine = new RuleEngine();
$result = $engine->analyse($text, $docType, $token);

// Generate share token and save to scan
$shareToken = bin2hex(random_bytes(16));
$db = getDB();
$stmt = $db->prepare("UPDATE scans SET share_token = ? WHERE id = ?");
$stmt->bind_param('si', $shareToken, $result['scan_id']);
$stmt->execute();

$result['share_token'] = $shareToken;
$result['share_url']   = 'http://' . $_SERVER['HTTP_HOST'] . '/legal-clause-simplifier/scan.php?id=' . $shareToken;

echo json_encode($result);
?>
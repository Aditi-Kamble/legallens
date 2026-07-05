<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

session_start();

// Only show history if user is logged in
if (!isset($_SESSION['user_id']) && !isset($_SESSION['token'])) {
    echo json_encode([]);
    exit;
}

$token = isset($_SESSION['token']) ? $_SESSION['token'] : '';

if (!$token) {
    echo json_encode([]);
    exit;
}

$db   = getDB();
$stmt = $db->prepare(
    "SELECT id, doc_type, overall_score, scanned_at, share_token,
     (SELECT COUNT(*) FROM scan_flags WHERE scan_id = scans.id) AS flag_count
     FROM scans WHERE session_token = ? ORDER BY scanned_at DESC LIMIT 10"
);
$stmt->bind_param('s', $token);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
echo json_encode($rows);
?>
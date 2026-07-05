<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php'); exit;
}
require_once '../config/db.php';
$db = getDB();

$id            = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$category      = trim($_POST['category'] ?? '');
$keywords      = trim($_POST['pattern_keywords'] ?? '');
$risk          = (int)($_POST['risk_score'] ?? 5);
$plain         = trim($_POST['plain_english'] ?? '');
$color         = $_POST['flag_color'] ?? 'red';

if (!$category || !$keywords || !$plain) {
    header('Location: dashboard.php'); exit;
}

if ($id > 0) {
    // UPDATE
    $stmt = $db->prepare(
        "UPDATE clause_rules SET category=?, pattern_keywords=?, risk_score=?, plain_english=?, flag_color=? WHERE id=?"
    );
    $stmt->bind_param('ssissi', $category, $keywords, $risk, $plain, $color, $id);
} else {
    // INSERT
    $stmt = $db->prepare(
        "INSERT INTO clause_rules (category, pattern_keywords, risk_score, plain_english, flag_color) VALUES (?,?,?,?,?)"
    );
    $stmt->bind_param('ssiss', $category, $keywords, $risk, $plain, $color);
}

$stmt->execute();
header('Location: dashboard.php?saved=1');
exit;
?>
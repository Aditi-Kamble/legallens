<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php'); exit;
}
require_once '../config/db.php';
$db = getDB();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $db->prepare("DELETE FROM clause_rules WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: dashboard.php?deleted=1');
exit;
?>
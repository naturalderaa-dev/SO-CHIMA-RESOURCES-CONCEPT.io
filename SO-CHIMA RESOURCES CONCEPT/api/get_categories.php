<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$pdo = require_once __DIR__ . '/../config/database.php';

try {
    if (!$pdo) {
        echo json_encode([]);
        exit;
    }
    $stmt = $pdo->query("SELECT id, label FROM categories ORDER BY sort_order");
    echo json_encode($stmt->fetchAll());
} catch (Exception $e) {
    echo json_encode([]);
}

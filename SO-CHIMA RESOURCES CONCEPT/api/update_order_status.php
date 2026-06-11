<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');

$pdo = require_once __DIR__ . '/../config/database.php';
if (!$pdo) { http_response_code(503); echo json_encode(['error' => 'Database not available']); exit; }
session_start();

if (empty($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (!in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'POST'])) {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id = (int) ($input['id'] ?? 0);
$status = $input['status'] ?? '';
$type = $input['type'] ?? 'retail';
$field = $input['field'] ?? ''; // 'paid' or 'delivered'
$value = $input['value'] ?? 0;

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'ID is required']);
    exit;
}

try {
    // Handle paid/delivered toggle
    if ($field && in_array($field, ['paid', 'delivered'])) {
        $stmt = $pdo->prepare("UPDATE orders SET `$field` = ? WHERE id = ?");
        $stmt->execute([(int) $value, $id]);
        echo json_encode(['success' => true, 'message' => ucfirst($field) . ' status updated']);
    } 
    // Handle status update
    elseif ($status) {
        if ($type === 'wholesale') {
            $stmt = $pdo->prepare("UPDATE wholesale_orders SET status = ? WHERE id = ?");
        } else {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        }
        $stmt->execute([$status, $id]);
        echo json_encode(['success' => true, 'message' => 'Order status updated']);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Status or field is required']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

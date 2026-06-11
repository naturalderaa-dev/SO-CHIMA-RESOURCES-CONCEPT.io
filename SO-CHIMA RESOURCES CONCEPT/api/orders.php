<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$pdo = require_once __DIR__ . '/../config/database.php';

if (!$pdo) { http_response_code(503); echo json_encode(['error' => 'Database not available']); exit; }

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_GET['id'] ?? 0;
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Order ID is required']);
        exit;
    }
    try {
        $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
        $stmt->execute([$id]);
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true, 'message' => 'Order deleted']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 50;

try {
    $stmt = $pdo->prepare("SELECT id, customer_name, phone, address, town, subtotal, delivery_fee, total, status, paid, delivered, created_at FROM orders ORDER BY created_at DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    $orders = $stmt->fetchAll();

    foreach ($orders as &$o) {
        $o['subtotal'] = (float) $o['subtotal'];
        $o['delivery_fee'] = (float) $o['delivery_fee'];
        $o['total'] = (float) $o['total'];
        $o['paid'] = (int) $o['paid'];
        $o['delivered'] = (int) $o['delivered'];
    }

    echo json_encode($orders);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

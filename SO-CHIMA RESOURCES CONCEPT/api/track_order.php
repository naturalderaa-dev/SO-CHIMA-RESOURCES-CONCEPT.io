<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$pdo = require_once __DIR__ . '/../config/database.php';

$orderNo = $_GET['order_no'] ?? '';
$phone = $_GET['phone'] ?? '';

if (!$pdo) { http_response_code(503); echo json_encode(['error' => 'Database not available']); exit; }

if (!$orderNo || !$phone) {
    http_response_code(400);
    echo json_encode(['error' => 'Order ID and phone number are required']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, order_no, full_name, business_name, phone, delivery_address, total, status, created_at FROM wholesale_orders WHERE order_no = ? AND phone = ?");
    $stmt->execute([$orderNo, $phone]);
    $order = $stmt->fetch();

    if (!$order) {
        $stmt2 = $pdo->prepare("SELECT id, customer_name, phone, address, town, total, status, created_at FROM orders WHERE id = ? AND phone = ?");
        $stmt2->execute([(int) $orderNo, $phone]);
        $order = $stmt2->fetch();
        if ($order) {
            $order['order_no'] = '#' . $order['id'];
            $order['full_name'] = $order['customer_name'];
            $order['delivery_address'] = $order['address'] . ', ' . $order['town'];
        }
    }

    if (!$order) {
        http_response_code(404);
        echo json_encode(['error' => 'Order not found. Please check your Order ID and Phone Number.']);
        exit;
    }

    $order['total'] = (float) $order['total'];
    echo json_encode($order);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

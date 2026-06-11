<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');

$pdo = require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$name = trim($input['name'] ?? '');
$phone = trim($input['phone'] ?? '');
$address = trim($input['address'] ?? '');
$town = trim($input['town'] ?? '');
$email = trim($input['email'] ?? '');
$businessName = trim($input['business_name'] ?? '');
$notes = trim($input['notes'] ?? '');
$orderType = $input['order_type'] ?? 'retail';
$items = $input['items'] ?? [];

if (!$pdo) { http_response_code(503); echo json_encode(['error' => 'Database not available']); exit; }

if (!$name || !$phone || !$address || !$town || empty($items)) {
    http_response_code(400);
    echo json_encode(['error' => 'All fields and at least one item are required']);
    exit;
}

try {
    $pdo->beginTransaction();

    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += $item['price'] * $item['qty'];
    }
    $delivery = $subtotal >= 10000 ? 0 : 500;
    $total = $subtotal + $delivery;

    $stmt = $pdo->prepare("INSERT INTO orders (customer_name, phone, address, town, email, business_name, order_type, notes, subtotal, delivery_fee, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $phone, $address, $town, $email, $businessName, $orderType, $notes, $subtotal, $delivery, $total]);
    $orderId = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, qty) VALUES (?, ?, ?, ?, ?)");
    foreach ($items as $item) {
        $stmt->execute([
            $orderId,
            $item['product_id'] ?? null,
            $item['name'],
            $item['price'],
            $item['qty'],
        ]);
    }

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'order_id' => $orderId,
        'message' => 'Order placed successfully',
    ]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

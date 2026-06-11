<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$pdo = require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    $fullName = trim($input['full_name'] ?? '');
    $businessName = trim($input['business_name'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $email = trim($input['email'] ?? '');
    $address = trim($input['delivery_address'] ?? '');
    $items = $input['items'] ?? [];
    $notes = trim($input['notes'] ?? '');

    if (!$pdo) { http_response_code(503); echo json_encode(['error' => 'Database not available']); exit; }

    if (!$fullName || !$phone || !$address || empty($items)) {
        http_response_code(400);
        echo json_encode(['error' => 'Full name, phone, delivery address, and at least one item are required']);
        exit;
    }

    try {
        $orderNo = 'WS-' . strtoupper(substr(uniqid(), -6)) . '-' . date('y');

        $total = 0;
        foreach ($items as $item) {
            $total += ($item['price'] ?? 0) * ($item['qty'] ?? 0);
        }

        $stmt = $pdo->prepare("INSERT INTO wholesale_orders (order_no, full_name, business_name, phone, email, delivery_address, items, notes, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$orderNo, $fullName, $businessName, $phone, $email, $address, json_encode($items), $notes, $total]);

        echo json_encode([
            'success' => true,
            'order_no' => $orderNo,
            'message' => 'Thank you for your wholesale request. Our team will contact you within 24 hours to confirm pricing and delivery details.',
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    session_start();
    if (!$pdo) { http_response_code(503); echo json_encode(['error' => 'Database not available']); exit; }
    $orderNo = $_GET['order_no'] ?? '';
    $phone = $_GET['phone'] ?? '';

    if ($orderNo && $phone) {
        try {
            $stmt = $pdo->prepare("SELECT id, order_no, full_name, business_name, phone, delivery_address, items, notes, total, status, created_at FROM wholesale_orders WHERE order_no = ? AND phone = ?");
            $stmt->execute([$orderNo, $phone]);
            $order = $stmt->fetch();
            if ($order) {
                $order['items'] = json_decode($order['items'], true);
                $order['total'] = (float) $order['total'];
                echo json_encode($order);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Order not found']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
    }

    if (!empty($_SESSION['admin_logged_in'])) {
        $statusFilter = $_GET['status'] ?? '';
        try {
            $sql = "SELECT * FROM wholesale_orders ORDER BY created_at DESC";
            if ($statusFilter) {
                $stmt = $pdo->prepare("SELECT * FROM wholesale_orders WHERE status = ? ORDER BY created_at DESC");
                $stmt->execute([$statusFilter]);
            } else {
                $stmt = $pdo->query($sql);
            }
            $orders = $stmt->fetchAll();
            foreach ($orders as &$o) {
                $o['items'] = json_decode($o['items'], true);
                $o['total'] = (float) $o['total'];
            }
            echo json_encode($orders);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
    }

    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    session_start();
    if (empty($_SESSION['admin_logged_in'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $id = (int) ($input['id'] ?? 0);
    $status = $input['status'] ?? '';

    if (!$id || !$status) {
        http_response_code(400);
        echo json_encode(['error' => 'ID and status are required']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE wholesale_orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        echo json_encode(['success' => true, 'message' => 'Status updated']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    session_start();
    if (empty($_SESSION['admin_logged_in'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    $id = (int) ($_GET['id'] ?? 0);
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Wholesale order ID is required']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM wholesale_orders WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true, 'message' => 'Wholesale order deleted']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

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

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                $product = $stmt->fetch();
                if ($product) {
                    $product['price'] = (float) $product['price'];
                    $product['wholesale_price'] = $product['wholesale_price'] ? (float) $product['wholesale_price'] : null;
                    $product['old_price'] = $product['old_price'] ? (float) $product['old_price'] : null;
                    $product['stock'] = (int) $product['stock'];
                    echo json_encode($product);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Product not found']);
                }
            } else {
                $stmt = $pdo->query("SELECT * FROM products ORDER BY id");
                $products = $stmt->fetchAll();
                foreach ($products as &$p) {
                    $p['price'] = (float) $p['price'];
                    $p['wholesale_price'] = $p['wholesale_price'] ? (float) $p['wholesale_price'] : null;
                    $p['old_price'] = $p['old_price'] ? (float) $p['old_price'] : null;
                    $p['stock'] = (int) $p['stock'];
                }
                echo json_encode($products);
            }
            break;

        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            if (empty($input['name']) || empty($input['category']) || empty($input['price'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Name, category, and price are required']);
                exit;
            }

            $stmt = $pdo->prepare("INSERT INTO products (name, category, price, wholesale_price, old_price, image, unit, badge, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $input['name'],
                $input['category'],
                $input['price'],
                $input['wholesale_price'] ?? null,
                $input['old_price'] ?? null,
                $input['image'] ?? '',
                $input['unit'] ?? '',
                $input['badge'] ?? null,
                $input['stock'] ?? 100,
            ]);

            echo json_encode(['success' => true, 'id' => (int) $pdo->lastInsertId(), 'message' => 'Product created']);
            break;

        case 'PUT':
            $input = json_decode(file_get_contents('php://input'), true);
            if (empty($input['id'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Product ID is required']);
                exit;
            }

            $fields = [];
            $params = [];
            foreach (['name', 'category', 'price', 'wholesale_price', 'old_price', 'image', 'unit', 'badge', 'stock'] as $f) {
                if (isset($input[$f])) {
                    $fields[] = "$f = ?";
                    $params[] = $input[$f];
                }
            }
            if (empty($fields)) {
                http_response_code(400);
                echo json_encode(['error' => 'No fields to update']);
                exit;
            }

            $params[] = $input['id'];
            $stmt = $pdo->prepare("UPDATE products SET " . implode(', ', $fields) . " WHERE id = ?");
            $stmt->execute($params);

            echo json_encode(['success' => true, 'message' => 'Product updated']);
            break;

        case 'DELETE':
            $id = $_GET['id'] ?? null;
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'Product ID is required']);
                exit;
            }

            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode(['success' => true, 'message' => 'Product deleted']);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

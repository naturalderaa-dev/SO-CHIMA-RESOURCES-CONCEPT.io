<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$pdo = require_once __DIR__ . '/../config/database.php';
if (!$pdo) { http_response_code(503); echo json_encode(['error' => 'Database not available']); exit; }

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$period = $_GET['period'] ?? 'daily';

try {
    switch ($period) {
        case 'daily':
            $groupFormat = "DATE(created_at)";
            $selectFormat = "DATE(created_at) AS label";
            $orderClause = "label DESC";
            $limit = 14;
            $where = "created_at >= DATE_SUB(NOW(), INTERVAL 14 DAY)";
            break;
        case 'weekly':
            $groupFormat = "YEARWEEK(created_at, 1)";
            $selectFormat = "CONCAT('Week ', WEEK(created_at, 1), ', ', YEAR(created_at)) AS label";
            $orderClause = "label DESC";
            $limit = 12;
            $where = "created_at >= DATE_SUB(NOW(), INTERVAL 12 WEEK)";
            break;
        case 'monthly':
            $groupFormat = "DATE_FORMAT(created_at, '%Y-%m')";
            $selectFormat = "DATE_FORMAT(created_at, '%M %Y') AS label";
            $orderClause = "label DESC";
            $limit = 12;
            $where = "created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)";
            break;
        case 'yearly':
            $groupFormat = "YEAR(created_at)";
            $selectFormat = "YEAR(created_at) AS label";
            $orderClause = "label DESC";
            $limit = 10;
            $where = "1=1";
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid period']);
            exit;
    }

    $chart = $pdo->prepare("
        SELECT $selectFormat, COUNT(*) AS order_count, COALESCE(SUM(total), 0) AS revenue
        FROM orders
        WHERE $where AND status != 'cancelled'
        GROUP BY $groupFormat
        ORDER BY $orderClause
        LIMIT $limit
    ");
    $chart->execute();
    $chartData = $chart->fetchAll();
    $chartData = array_reverse($chartData);

    foreach ($chartData as &$r) {
        $r['revenue'] = (float) $r['revenue'];
        $r['order_count'] = (int) $r['order_count'];
    }

    // Summary stats
    $summary = $pdo->query("
        SELECT
            COUNT(*) AS total_orders,
            COALESCE(SUM(total), 0) AS total_revenue,
            COALESCE(AVG(total), 0) AS avg_order_value
        FROM orders WHERE status != 'cancelled'
    ")->fetch();

    $periodSummary = $pdo->prepare("
        SELECT
            COUNT(*) AS period_orders,
            COALESCE(SUM(total), 0) AS period_revenue
        FROM orders
        WHERE $where AND status != 'cancelled'
    ");
    $periodSummary->execute();
    $ps = $periodSummary->fetch();

    // Top products
    $topProducts = $pdo->query("
        SELECT oi.product_name, SUM(oi.qty) AS qty_sold, SUM(oi.qty * oi.price) AS revenue
        FROM order_items oi
        JOIN orders o ON o.id = oi.order_id
        WHERE o.status != 'cancelled'
        GROUP BY oi.product_name
        ORDER BY qty_sold DESC
        LIMIT 10
    ")->fetchAll();

    foreach ($topProducts as &$p) {
        $p['qty_sold'] = (int) $p['qty_sold'];
        $p['revenue'] = (float) $p['revenue'];
    }

    echo json_encode([
        'summary' => [
            'total_orders' => (int) $summary['total_orders'],
            'total_revenue' => (float) $summary['total_revenue'],
            'avg_order_value' => (float) $summary['avg_order_value'],
            'period_orders' => (int) $ps['period_orders'],
            'period_revenue' => (float) $ps['period_revenue'],
        ],
        'chart' => $chartData,
        'top_products' => $topProducts,
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

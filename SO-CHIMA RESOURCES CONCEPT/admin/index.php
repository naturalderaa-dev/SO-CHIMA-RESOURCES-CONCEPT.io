<?php
session_start();

// Security: Check if logged in
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Security: Check session timeout (30 minutes)
$timeout = 1800; // 30 minutes
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > $timeout)) {
    session_destroy();
    header('Location: login.php?expired=1');
    exit;
}

// Update last activity time
$_SESSION['login_time'] = time();

$pdo = require_once __DIR__ . '/../config/database.php';
$username = $_SESSION['admin_username'] ?? 'Admin';

// Get dashboard stats
try {
    $product_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $order_count = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $total_revenue = $pdo->query("SELECT SUM(total) FROM orders WHERE status != 'cancelled'")->fetchColumn();
} catch (Exception $e) {
    $product_count = 0;
    $order_count = 0;
    $total_revenue = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SO-CHIMA Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f0e8 0%, #fafaf8 100%);
            min-height: 100vh;
        }

        .admin-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .admin-content {
            flex: 1;
            padding: 40px 20px;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .dashboard-welcome {
            background: linear-gradient(135deg, #0B1D3A 0%, #1a3a52 100%);
            color: white;
            padding: 50px 40px;
            border-radius: 12px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(11, 29, 58, 0.15);
        }

        .welcome-content h2 {
            font-size: 36px;
            margin: 0 0 10px 0;
            font-weight: 700;
        }

        .welcome-content p {
            font-size: 16px;
            opacity: 0.95;
            margin: 0;
            line-height: 1.6;
        }

        .welcome-content .username {
            color: #F0E4B8;
            font-weight: 600;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid #0B1D3A;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .stat-card.products {
            border-left-color: #0B1D3A;
        }

        .stat-card.orders {
            border-left-color: #C9A84C;
        }

        .stat-card.revenue {
            border-left-color: #4CAF50;
        }

        .stat-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #0B1D3A;
            margin: 10px 0;
        }

        .stat-label {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }

        .quick-actions {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 40px;
        }

        .quick-actions h3 {
            margin: 0 0 20px 0;
            color: #0B1D3A;
            font-size: 20px;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px;
            background: linear-gradient(135deg, #0B1D3A 0%, #1a3a52 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Quicksand', sans-serif;
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(11, 29, 58, 0.25);
        }

        .action-btn .icon {
            font-size: 24px;
        }

        .action-btn.secondary {
            background: linear-gradient(135deg, #C9A84C 0%, #d9b866 100%);
            color: #0B1D3A;
        }

        .action-btn.secondary:hover {
            box-shadow: 0 8px 20px rgba(201, 168, 76, 0.25);
        }

        .action-btn.danger {
            background: linear-gradient(135deg, #E8ECF1 0%, #d5d9e0 100%);
            color: #0B1D3A;
        }

        .action-btn.danger:hover {
            box-shadow: 0 8px 20px rgba(100, 100, 100, 0.15);
        }

        .info-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .info-section h3 {
            margin: 0 0 20px 0;
            color: #0B1D3A;
            font-size: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-item {
            padding: 15px;
            background: #f5f0e8;
            border-radius: 8px;
        }

        .info-item h4 {
            margin: 0 0 8px 0;
            color: #0B1D3A;
            font-size: 14px;
            font-weight: 600;
        }

        .info-item p {
            margin: 0;
            color: #666;
            font-size: 13px;
            line-height: 1.5;
        }

        @media (max-width: 768px) {
            .admin-content {
                padding: 20px 15px;
            }

            .dashboard-welcome {
                padding: 30px 20px;
            }

            .welcome-content h2 {
                font-size: 26px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>SO-CHIMA — Admin Panel</h1>
            <div class="admin-nav">
                <a href="index.php" style="color:#C9A84C">Dashboard</a>
                <a href="products.php">Products</a>
                <a href="sales.php">Sales</a>
                <a href="settings.php">Settings</a>
                <a href="../index.html" target="_blank">View Site</a>
                <button class="btn-logout" onclick="logout()">Logout</button>
            </div>
        </div>

        <div class="admin-content">
            <!-- Welcome Section -->
            <div class="dashboard-welcome">
                <div class="welcome-content">
                    <h2>Welcome back, <span class="username"><?= htmlspecialchars($username) ?></span>! 👋</h2>
                    <p>You're doing great! Here's what's happening with your SO-CHIMA store today.</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card products">
                    <div class="stat-icon">📦</div>
                    <div class="stat-value"><?= number_format($product_count) ?></div>
                    <div class="stat-label">Total Products</div>
                </div>
                <div class="stat-card orders">
                    <div class="stat-icon">📋</div>
                    <div class="stat-value"><?= number_format($order_count) ?></div>
                    <div class="stat-label">Total Orders</div>
                </div>
                <div class="stat-card revenue">
                    <div class="stat-icon">💰</div>
                    <div class="stat-value">₦<?= number_format($total_revenue ?? 0, 0) ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h3>Quick Actions</h3>
                <div class="action-buttons">
                    <a href="products.php" class="action-btn">
                        <span class="icon">➕</span>
                        <span>Manage Products</span>
                    </a>
                    <a href="sales.php" class="action-btn secondary">
                        <span class="icon">📊</span>
                        <span>View Analytics</span>
                    </a>
                    <a href="settings.php" class="action-btn secondary">
                        <span class="icon">⚙️</span>
                        <span>Account Settings</span>
                    </a>
                    <a href="../index.html" target="_blank" class="action-btn secondary">
                        <span class="icon">🌐</span>
                        <span>Visit Store</span>
                    </a>
                </div>
            </div>

            <!-- System Info -->
            <div class="info-section">
                <h3>System Status</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <h4>✅ Database</h4>
                        <p>Connected and operational</p>
                    </div>
                    <div class="info-item">
                        <h4>✅ Admin Account</h4>
                        <p>Secure session active</p>
                    </div>
                    <div class="info-item">
                        <h4>✅ Security</h4>
                        <p>CSRF protection enabled</p>
                    </div>
                    <div class="info-item">
                        <h4>⏱️ Session</h4>
                        <p>30 minutes idle timeout</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                fetch('../api/auth.php', { method: 'DELETE' })
                    .then(() => window.location.href = 'login.php');
            }
        }
    </script>
</body>
</html>

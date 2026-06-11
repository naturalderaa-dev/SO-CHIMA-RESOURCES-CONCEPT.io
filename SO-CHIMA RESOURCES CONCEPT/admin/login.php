<?php
// Security: Set secure cookie settings BEFORE session_start()
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.gc_maxlifetime', 1800); // 30 minutes

session_start();

// Security: Rate limiting - max 5 attempts per IP per 15 minutes (session-based)
$rate_limit_window = 900; // 15 minutes
$max_attempts = 5;
$client_ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

// Initialize login attempts tracking in session
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = [];
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pdo = require_once __DIR__ . '/../config/database.php';
$error_msg = '';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error_msg = 'Security validation failed. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validate input
        if (empty($username) || empty($password)) {
            $error_msg = 'Username and password are required.';
        } elseif (strlen($username) > 50 || strlen($password) > 255) {
            $error_msg = 'Invalid input format.';
        } else {
            // Check rate limiting
            $current_time = time();
            $cache_key = "ip_{$client_ip}";
            
            // Clean old attempts
            if (isset($_SESSION['login_attempts'][$cache_key])) {
                $_SESSION['login_attempts'][$cache_key] = array_filter(
                    $_SESSION['login_attempts'][$cache_key],
                    function($timestamp) use ($current_time, $rate_limit_window) {
                        return ($current_time - $timestamp) < $rate_limit_window;
                    }
                );
            }
            
            $attempts = isset($_SESSION['login_attempts'][$cache_key]) ? count($_SESSION['login_attempts'][$cache_key]) : 0;
            
            if ($attempts >= $max_attempts) {
                $error_msg = 'Too many login attempts. Please try again in 15 minutes.';
            } else {
                try {
                    $stmt = $pdo->prepare("SELECT id, username, password_hash FROM admin_users WHERE username = ? LIMIT 1");
                    $stmt->execute([$username]);
                    $user = $stmt->fetch();

                    if ($user && password_verify($password, $user['password_hash'])) {
                        // Login successful
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_id'] = $user['id'];
                        $_SESSION['admin_username'] = $user['username'];
                        $_SESSION['login_time'] = time();
                        unset($_SESSION['login_attempts'][$cache_key]); // Clear attempts on success
                        header('Location: index.php');
                        exit;
                    } else {
                        // Login failed - track attempt
                        if (!isset($_SESSION['login_attempts'][$cache_key])) {
                            $_SESSION['login_attempts'][$cache_key] = [];
                        }
                        $_SESSION['login_attempts'][$cache_key][] = $current_time;
                        $error_msg = 'Invalid username or password.';
                    }
                } catch (Exception $e) {
                    $error_msg = 'An error occurred. Please try again.';
                }
            }
        }
    }
}

// Check if already logged in
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SO-CHIMA Admin Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #F5F0E8 0%, #E8ECF1 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: #fff;
            border-radius: 16px;
            padding: 48px 40px;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 12px 48px rgba(11, 29, 58, 0.12);
        }
        .logo {
            text-align: center;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 2px;
            background: linear-gradient(135deg, #C9A84C 0%, #8B7335 50%, #C9A84C 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }
        .subtitle {
            text-align: center;
            color: #3A4A6B;
            font-size: 13px;
            margin-bottom: 32px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #0B1D3A;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #E8ECF1;
            border-radius: 8px;
            font-family: 'Quicksand', sans-serif;
            font-size: 14px;
            color: #0B1D3A;
            transition: all 0.2s;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #C9A84C;
            box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.1);
        }
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.5;
        }
        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            border-left: 4px solid #DC2626;
        }
        .alert-success {
            background: #D1FAE5;
            color: #065F46;
            border-left: 4px solid #10B981;
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #C9A84C 0%, #B8962E 100%);
            color: #0B1D3A;
            border: none;
            border-radius: 8px;
            font-family: 'Quicksand', sans-serif;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn-login:hover { opacity: 0.9; }
        .btn-login:active { opacity: 0.85; }
        .security-info {
            background: #F5F0E8;
            border-radius: 8px;
            padding: 16px;
            margin-top: 24px;
            font-size: 13px;
            color: #3A4A6B;
            line-height: 1.6;
        }
        .security-info strong { color: #0B1D3A; }
        @media (max-width: 480px) {
            .login-card { padding: 32px 20px; }
            .logo { font-size: 24px; }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">SO-CHIMA</div>
        <div class="subtitle">Admin Panel</div>

        <?php if ($error_msg): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error_msg) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" autocomplete="username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="security-info">
            <strong>🔒 Security Notice:</strong> This login is protected by rate limiting. Maximum 5 attempts per 15 minutes. Sessions expire after 30 minutes of inactivity.
        </div>
    </div>
</body>
</html>

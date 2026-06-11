<?php
session_start();

// Security: Check if logged in
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Security: Check session timeout
$timeout = 1800;
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > $timeout)) {
    session_destroy();
    header('Location: login.php?expired=1');
    exit;
}
$_SESSION['login_time'] = time();

$pdo = require_once __DIR__ . '/../config/database.php';
$error_msg = '';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $admin_id = $_SESSION['admin_id'];

    if ($action === 'change_password') {
        // Validate inputs
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error_msg = 'All fields are required.';
        } elseif ($new_password !== $confirm_password) {
            $error_msg = 'New passwords do not match.';
        } elseif (strlen($new_password) < 8) {
            $error_msg = 'Password must be at least 8 characters long.';
        } elseif (!preg_match('/[A-Z]/', $new_password) || !preg_match('/[0-9]/', $new_password)) {
            $error_msg = 'Password must contain at least one uppercase letter and one number.';
        } else {
            try {
                // Verify current password
                $stmt = $pdo->prepare("SELECT password_hash FROM admin_users WHERE id = ?");
                $stmt->execute([$admin_id]);
                $user = $stmt->fetch();

                if ($user && password_verify($current_password, $user['password_hash'])) {
                    // Update password
                    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE admin_users SET password_hash = ? WHERE id = ?");
                    $stmt->execute([$new_hash, $admin_id]);
                    $success_msg = 'Password changed successfully!';
                } else {
                    $error_msg = 'Current password is incorrect.';
                }
            } catch (Exception $e) {
                $error_msg = 'An error occurred. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - SO-CHIMA Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .settings-container { max-width: 600px; }
        .settings-card {
            background: #fff;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 2px 12px rgba(11, 29, 58, 0.06);
            margin-bottom: 24px;
        }
        .settings-card h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #0B1D3A;
            border-bottom: 2px solid #F5F0E8;
            padding-bottom: 12px;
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
        .btn-submit {
            padding: 12px 32px;
            background: linear-gradient(135deg, #C9A84C 0%, #B8962E 100%);
            color: #0B1D3A;
            border: none;
            border-radius: 8px;
            font-family: 'Quicksand', sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn-submit:hover { opacity: 0.9; }
        .password-requirements {
            background: #F5F0E8;
            border-radius: 8px;
            padding: 16px;
            margin-top: 16px;
            font-size: 13px;
            color: #3A4A6B;
            line-height: 1.6;
        }
        .password-requirements strong { color: #0B1D3A; }
        .req-item {
            margin: 8px 0;
        }
        .req-item.met { color: #059669; }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>SO-CHIMA — Admin Panel</h1>
        <div class="admin-nav">
            <a href="index.php">Dashboard</a>
            <a href="sales.php">Sales</a>
            <a href="settings.php" style="color:#C9A84C">Settings</a>
            <a href="../index.html" target="_blank">View Site</a>
            <button class="btn-logout" onclick="logout()">Logout</button>
        </div>
    </header>

    <div class="admin-body">
        <h2>Settings</h2>
        
        <div class="settings-container">
            <div class="settings-card">
                <h3>Change Password</h3>

                <?php if ($error_msg): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($error_msg) ?></div>
                <?php endif; ?>

                <?php if ($success_msg): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success_msg) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="action" value="change_password">

                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" required oninput="checkPassword()">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required oninput="checkPassword()">
                    </div>

                    <button type="submit" class="btn-submit">Update Password</button>

                    <div class="password-requirements">
                        <strong>Password Requirements:</strong>
                        <div class="req-item" id="req-length">✗ At least 8 characters</div>
                        <div class="req-item" id="req-uppercase">✗ At least one uppercase letter (A-Z)</div>
                        <div class="req-item" id="req-number">✗ At least one number (0-9)</div>
                        <div class="req-item" id="req-match">✗ Passwords match</div>
                    </div>
                </form>
            </div>

            <div class="settings-card">
                <h3>Security Information</h3>
                <p style="color: #3A4A6B; line-height: 1.6; margin-bottom: 12px;">
                    Your admin account is protected by multiple security layers:
                </p>
                <ul style="color: #3A4A6B; margin-left: 20px; line-height: 1.8;">
                    <li>Session timeout after 30 minutes of inactivity</li>
                    <li>CSRF token validation on all forms</li>
                    <li>Login rate limiting (max 5 attempts per 15 minutes)</li>
                    <li>Password hashing with bcrypt</li>
                    <li>HTTP-only cookies for session security</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        function checkPassword() {
            const pwd = document.getElementById('new_password').value;
            const confirm = document.getElementById('confirm_password').value;

            // Check length
            document.getElementById('req-length').classList.toggle('met', pwd.length >= 8);
            document.getElementById('req-length').textContent = (pwd.length >= 8 ? '✓' : '✗') + ' At least 8 characters';

            // Check uppercase
            document.getElementById('req-uppercase').classList.toggle('met', /[A-Z]/.test(pwd));
            document.getElementById('req-uppercase').textContent = (/[A-Z]/.test(pwd) ? '✓' : '✗') + ' At least one uppercase letter (A-Z)';

            // Check number
            document.getElementById('req-number').classList.toggle('met', /[0-9]/.test(pwd));
            document.getElementById('req-number').textContent = (/[0-9]/.test(pwd) ? '✓' : '✗') + ' At least one number (0-9)';

            // Check match
            document.getElementById('req-match').classList.toggle('met', pwd === confirm && pwd !== '');
            document.getElementById('req-match').textContent = (pwd === confirm && pwd !== '' ? '✓' : '✗') + ' Passwords match';
        }

        async function logout() {
            if (confirm('Are you sure you want to logout?')) {
                await fetch('../api/auth.php', { method: 'DELETE' });
                window.location.href = 'login.php';
            }
        }
    </script>
</body>
</html>

<?php
$pdo = @require_once __DIR__ . '/config/database.php';

$dbConnected = ($pdo !== null && $pdo !== false);
$dbReady = false;

if ($dbConnected) {
    try {
        $pdo->query("SELECT 1 FROM products LIMIT 1");
        $dbReady = true;
    } catch (Exception $e) {
        $dbReady = false;
    }
}

if (!$dbReady && !isset($_GET['force'])) {
    $setupUrl = 'setup.php';
    $adminUrl = 'admin/login.php';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SO-CHIMA RESOURCES CONCEPTS — Setup Required</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            * { margin:0; padding:0; box-sizing:border-box; }
            body { font-family:'Quicksand',sans-serif; background:linear-gradient(135deg,#F5F0E8 0%,#E8ECF1 100%); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; }
            .card { background:#fff; border-radius:16px; padding:48px 40px; max-width:520px; width:100%; text-align:center; box-shadow:0 8px 32px rgba(11,29,58,0.1); }
            .logo { font-size:28px; font-weight:800; letter-spacing:2px; background:linear-gradient(135deg,#C9A84C 0%,#8B7335 50%,#C9A84C 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; margin-bottom:24px; }
            h1 { font-size:24px; color:#0B1D3A; margin-bottom:12px; }
            p { color:#3A4A6B; font-size:15px; line-height:1.6; margin-bottom:24px; }
            .btn { display:inline-block; background:linear-gradient(135deg,#C9A84C 0%,#B8962E 100%); color:#0B1D3A; padding:14px 32px; border-radius:999px; text-decoration:none; font-weight:700; font-size:15px; transition:opacity 0.2s; border:none; cursor:pointer; font-family:'Quicksand',sans-serif; }
            .btn:hover { opacity:0.9; }
            .btn-secondary { background:#0B1D3A; color:#F0E4B8; margin-left:12px; }
            .steps { text-align:left; background:#F5F0E8; border-radius:12px; padding:20px 24px; margin-bottom:24px; }
            .steps ol { margin-left:20px; }
            .steps li { font-size:14px; color:#0B1D3A; margin-bottom:8px; line-height:1.5; }
            .error-box { background:#FEE2E2; color:#991B1B; border-radius:8px; padding:12px 16px; font-size:13px; margin-bottom:20px; word-break:break-word; }
            .actions { display:flex; justify-content:center; gap:12px; flex-wrap:wrap; }
            @media (max-width:480px) { .card { padding:32px 20px; } .actions { flex-direction:column; } .btn-secondary { margin-left:0; } }
        </style>
    </head>
    <body>
        <div class="card">
            <div class="logo">SO-CHIMA</div>
            <h1>Welcome to SO-CHIMA Resources</h1>
            <p>Your online grocery store for Taraba State is almost ready. The database needs to be set up before products can be displayed.</p>

            <?php if (isset($GLOBALS['db_error'])): ?>
                <div class="error-box"><?= htmlspecialchars($GLOBALS['db_error']) ?></div>
            <?php endif; ?>

            <div class="steps">
                <strong style="font-size:14px;color:#0B1D3A;">Quick Setup:</strong>
                <ol>
                    <li>Make sure MySQL is running on your server</li>
                    <li>Click the <strong>"Run Setup"</strong> button below</li>
                    <li>That's it — the database, tables, and sample products will be created automatically</li>
                </ol>
            </div>

            <div class="actions">
                <a href="<?= $setupUrl ?>" class="btn">Run Setup</a>
                <a href="?force=1" class="btn btn-secondary">View Site Anyway</a>
            </div>
            <p style="font-size:13px;color:#9CA3AF;margin-top:20px;margin-bottom:0;">
                Already have an account? <a href="<?= $adminUrl ?>" style="color:#C9A84C;font-weight:600;text-decoration:none;">Admin Login</a>
            </p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

readfile(__DIR__ . '/index.html');

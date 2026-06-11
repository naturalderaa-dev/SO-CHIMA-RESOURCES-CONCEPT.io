<?php
$pdo = require_once __DIR__ . '/config/database.php';
$count = 0;
if ($pdo) {
    try { $count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(); } catch (Exception $e) { $count = -1; }
}
?>
<!DOCTYPE html>
<html><body style="font-family:sans-serif;padding:40px">
<h2>Diagnostic</h2>
<p>Products in DB: <strong><?= $count ?></strong></p>
<p><a href="api/get_products.php" target="_blank">Test API (get_products.php)</a></p>
<p><a href="index.html">Go to Store</a></p>
<p>Database connection: <strong style="color:<?= $pdo ? 'green' : 'red' ?>"><?= $pdo ? 'Connected' : 'Failed — check config/database.php settings' ?></strong></p>
<p>If products show 0 on the store page, open DevTools (F12) &gt; Console and check for errors, then hard refresh (Ctrl+F5).</p>
<script>
fetch('api/get_products.php?_='+Date.now())
  .then(r => r.json())
  .then(data => { document.body.innerHTML += '<p>API fetch OK: <strong>'+data.length+'</strong> products returned</p>'; })
  .catch(e => { document.body.innerHTML += '<p style=color:red>API fetch FAILED: '+e.message+'</p>'; });
</script>
</body></html>

<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sales Analysis - SO-CHIMA Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
  <style>
    .sales-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 16px;
      margin-bottom: 32px;
    }
    .stat-card {
      background: #fff;
      border-radius: 12px;
      padding: 20px 24px;
      box-shadow: 0 2px 12px rgba(11, 29, 58, 0.06);
    }
    .stat-card .stat-label {
      font-size: 13px;
      font-weight: 600;
      color: #3A4A6B;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .stat-card .stat-value {
      font-size: 28px;
      font-weight: 800;
      color: #0B1D3A;
      margin-top: 4px;
    }
    .stat-card .stat-sub {
      font-size: 13px;
      color: #9CA3AF;
      margin-top: 2px;
    }
    .period-tabs {
      display: flex;
      gap: 8px;
      margin-bottom: 24px;
      flex-wrap: wrap;
    }
    .period-tab {
      padding: 8px 20px;
      border: 2px solid #E8ECF1;
      border-radius: 999px;
      background: #fff;
      font-family: 'Quicksand', sans-serif;
      font-weight: 600;
      font-size: 13px;
      color: #3A4A6B;
      cursor: pointer;
      transition: all 0.2s;
    }
    .period-tab:hover { border-color: #C9A84C; color: #0B1D3A; }
    .period-tab.active {
      background: #0B1D3A;
      color: #F0E4B8;
      border-color: #0B1D3A;
    }
    .chart-wrap {
      background: #fff;
      border-radius: 12px;
      padding: 24px;
      box-shadow: 0 2px 12px rgba(11, 29, 58, 0.06);
      margin-bottom: 32px;
    }
    .chart-wrap canvas { max-height: 360px; }
    .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px; }
    .top-products h3, .orders-list h3 {
      font-size: 16px;
      margin-bottom: 16px;
      color: #0B1D3A;
    }
    .top-products-table, .orders-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }
    .top-products-table th, .orders-table th {
      text-align: left;
      padding: 8px 12px;
      background: #F5F0E8;
      font-weight: 600;
      font-size: 12px;
      color: #3A4A6B;
      text-transform: uppercase;
    }
    .top-products-table td, .orders-table td {
      padding: 8px 12px;
      border-bottom: 1px solid #E8ECF1;
    }
    .top-products-table tr:hover td, .orders-table tr:hover td { background: #F5F0E8; }
    .rank-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: #C9A84C;
      color: #0B1D3A;
      font-weight: 700;
      font-size: 12px;
    }
    .order-status {
      display: inline-block;
      padding: 2px 10px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
    }
    .order-status.pending { background: #FEF3C7; color: #92400E; }
    .order-status.confirmed { background: #DBEAFE; color: #1E40AF; }
    .order-status.delivered { background: #D1FAE5; color: #065F46; }
    .order-status.cancelled { background: #FEE2E2; color: #991B1B; }
    .toggle-btn {
      padding: 4px 12px;
      border: 1px solid #E8ECF1;
      border-radius: 4px;
      background: #fff;
      cursor: pointer;
      font-size: 12px;
      font-weight: 600;
      color: #3A4A6B;
      transition: all 0.2s;
      font-family: 'Quicksand', sans-serif;
      border: none;
    }
    .toggle-btn:hover { background: #F5F0E8; }
    .toggle-btn.active { background: #0B1D3A; color: #F0E4B8; }
    .orders-scroll { max-height: 400px; overflow-y: auto; }
    @media (max-width: 768px) {
      .two-col { grid-template-columns: 1fr; }
      .sales-grid { grid-template-columns: repeat(2, 1fr); }
      .stat-card .stat-value { font-size: 20px; }
      .period-tab { font-size: 12px; padding: 6px 14px; }
      .chart-wrap { padding: 16px; }
      .top-products-table, .orders-table { font-size: 12px; }
    }
    @media (max-width: 480px) {
      .sales-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <header class="admin-header">
    <h1>SO-CHIMA — Admin Panel</h1>
    <button class="mobile-menu-toggle" onclick="document.querySelector('.admin-nav').classList.toggle('open')" aria-label="Toggle menu">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18"/><path d="M3 6h18"/><path d="M3 18h18"/></svg>
    </button>
    <div class="admin-nav">
      <a href="index.php">Products</a>
      <a href="sales.php" style="color:#C9A84C">Sales</a>
      <a href="settings.php">Settings</a>
      <a href="../index.html" target="_blank">View Site</a>
      <button class="btn-logout" onclick="logout()">Logout</button>
    </div>
  </header>

  <div class="admin-body">
    <h2 style="margin-bottom:20px">Sales Analysis</h2>

    <div class="sales-grid" id="stats-grid">
      <div class="stat-card"><div class="stat-label">Period Revenue</div><div class="stat-value" id="period-revenue">—</div><div class="stat-sub" id="period-sub">for selected period</div></div>
      <div class="stat-card"><div class="stat-label">Period Orders</div><div class="stat-value" id="period-orders">—</div><div class="stat-sub">in selected period</div></div>
      <div class="stat-card"><div class="stat-label">Total Revenue</div><div class="stat-value" id="total-revenue">—</div><div class="stat-sub">all time</div></div>
      <div class="stat-card"><div class="stat-label">Avg Order Value</div><div class="stat-value" id="avg-order">—</div><div class="stat-sub">per order</div></div>
    </div>

    <div class="period-tabs">
      <button class="period-tab active" data-period="daily" onclick="switchPeriod('daily')">Daily</button>
      <button class="period-tab" data-period="weekly" onclick="switchPeriod('weekly')">Weekly</button>
      <button class="period-tab" data-period="monthly" onclick="switchPeriod('monthly')">Monthly</button>
      <button class="period-tab" data-period="yearly" onclick="switchPeriod('yearly')">Yearly</button>
    </div>

    <div class="chart-wrap">
      <canvas id="sales-chart"></canvas>
    </div>

    <div class="two-col">
      <div class="top-products">
        <h3>Top Selling Products</h3>
        <table class="top-products-table">
          <thead><tr><th>#</th><th>Product</th><th>Qty Sold</th><th>Revenue</th></tr></thead>
          <tbody id="top-products-tbody"></tbody>
        </table>
      </div>
      <div class="orders-list">
        <h3>Recent Orders</h3>
        <div class="orders-scroll">
          <table class="orders-table">
            <thead><tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Paid</th><th>Delivered</th><th>Date</th></tr></thead>
            <tbody id="recent-orders-tbody"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    let salesChart = null;

    async function loadSales(period) {
      try {
        const res = await fetch(`../api/sales.php?period=${period}`);
        if (res.status === 401) { window.location.href = 'login.php'; return; }
        const data = await res.json();

        // Stats
        document.getElementById('period-revenue').textContent = '₦' + Number(data.summary.period_revenue).toLocaleString();
        document.getElementById('period-orders').textContent = data.summary.period_orders;
        document.getElementById('total-revenue').textContent = '₦' + Number(data.summary.total_revenue).toLocaleString();
        document.getElementById('avg-order').textContent = '₦' + Number(data.summary.avg_order_value).toLocaleString();
        document.getElementById('period-sub').textContent = period === 'daily' ? 'last 14 days' : period === 'weekly' ? 'last 12 weeks' : period === 'monthly' ? 'last 12 months' : 'all years';

        // Chart
        const labels = data.chart.map(r => r.label);
        const revenues = data.chart.map(r => r.revenue);
        const orders = data.chart.map(r => r.order_count);

        if (salesChart) salesChart.destroy();

        const ctx = document.getElementById('sales-chart').getContext('2d');
        salesChart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels,
            datasets: [
              {
                label: 'Revenue (₦)',
                data: revenues,
                backgroundColor: 'rgba(11, 29, 58, 0.8)',
                borderColor: '#0B1D3A',
                borderWidth: 1,
                borderRadius: 4,
                yAxisID: 'y',
              },
              {
                label: 'Orders',
                data: orders,
                backgroundColor: 'rgba(201, 168, 76, 0.8)',
                borderColor: '#C9A84C',
                borderWidth: 1,
                borderRadius: 4,
                yAxisID: 'y1',
              }
            ]
          },
          options: {
            responsive: true,
            plugins: {
              legend: { position: 'top', labels: { font: { family: 'Quicksand', weight: '600' } } }
            },
            scales: {
              y: {
                beginAtZero: true,
                ticks: { callback: v => '₦' + v.toLocaleString() },
                grid: { color: 'rgba(0,0,0,0.05)' }
              },
              y1: {
                beginAtZero: true,
                position: 'right',
                ticks: { precision: 0 },
                grid: { display: false }
              }
            }
          }
        });

        // Top products
        document.getElementById('top-products-tbody').innerHTML = data.top_products.map((p, i) => `
          <tr>
            <td><span class="rank-badge">${i + 1}</span></td>
            <td>${esc(p.product_name)}</td>
            <td>${p.qty_sold}</td>
            <td><strong>₦${Number(p.revenue).toLocaleString()}</strong></td>
          </tr>
        `).join('');

        // Recent orders
        const ordersRes = await fetch('../api/orders.php?limit=10');
        if (ordersRes.ok) {
          const ordersData = await ordersRes.json();
          document.getElementById('recent-orders-tbody').innerHTML = ordersData.map(o => `
            <tr>
              <td>#${o.id}</td>
              <td>${esc(o.customer_name)}</td>
              <td><strong>₦${Number(o.total).toLocaleString()}</strong></td>
              <td><span class="order-status ${o.status}">${o.status}</span></td>
              <td><button class="toggle-btn ${o.paid ? 'active' : ''}" onclick="toggleOrderStatus(${o.id}, 'paid', ${o.paid ? 0 : 1})">${o.paid ? '✓ Paid' : 'Not Paid'}</button></td>
              <td><button class="toggle-btn ${o.delivered ? 'active' : ''}" onclick="toggleOrderStatus(${o.id}, 'delivered', ${o.delivered ? 0 : 1})">${o.delivered ? '✓ Delivered' : 'Pending'}</button></td>
              <td>${o.created_at ? o.created_at.split(' ')[0] : ''}</td>
            </tr>
          `).join('');
        }

      } catch (e) {
        console.error('Failed to load sales data', e);
      }
    }

    function switchPeriod(period) {
      document.querySelectorAll('.period-tab').forEach(t => t.classList.toggle('active', t.dataset.period === period));
      loadSales(period);
    }

    function esc(s) {
      const d = document.createElement('div');
      d.textContent = s;
      return d.innerHTML;
    }

    async function toggleOrderStatus(orderId, field, value) {
      try {
        const res = await fetch('../api/update_order_status.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id: orderId, field: field, value: value })
        });
        if (res.ok) {
          loadSales('daily'); // Reload orders
        } else {
          alert('Failed to update order');
        }
      } catch (e) {
        console.error('Failed to update order status', e);
      }
    }

    async function logout() {
      await fetch('../api/auth.php', { method: 'DELETE' });
      window.location.href = 'login.php';
    }

    loadSales('daily');
  </script>
</body>
</html>

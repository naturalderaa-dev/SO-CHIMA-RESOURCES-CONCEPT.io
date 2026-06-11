<?php
session_start();

// Check if admin is logged in
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Check session timeout (30 minutes)
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > 1800)) {
    session_destroy();
    header('Location: login.php?expired=1');
    exit;
}
$_SESSION['login_time'] = time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f0e8 0%, #fafaf8 100%);
        }

        .admin-content {
            padding: 40px 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .admin-content > h2 {
            color: #0B1D3A;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .admin-content > p {
            color: #666;
            margin-bottom: 30px;
        }

        .products-section {
            padding: 0;
        }

        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .products-header h3 {
            color: #0B1D3A;
            font-size: 22px;
            margin: 0;
            font-weight: 700;
        }

        .btn-add-product {
            background: linear-gradient(135deg, #0B1D3A 0%, #1a3a52 100%);
            color: #F0E4B8;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: 'Quicksand', sans-serif;
        }

        .btn-add-product:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(11, 29, 58, 0.25);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #E8ECF1;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(11, 29, 58, 0.15);
        }

        .product-image-container {
            position: relative;
            width: 100%;
            height: 200px;
            background: #f5f0e8;
            overflow: hidden;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-img {
            transform: scale(1.05);
        }

        .product-image-container::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 60%, rgba(11, 29, 58, 0.05));
            pointer-events: none;
        }

        .product-info {
            padding: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 16px;
            font-weight: 700;
            color: #0B1D3A;
            margin: 0 0 8px 0;
            line-height: 1.3;
            min-height: 2.4em;
        }

        .product-category {
            font-size: 12px;
            color: #999;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .product-prices {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 12px;
            gap: 8px;
        }

        .price-label {
            font-size: 11px;
            color: #999;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .price-value {
            font-size: 16px;
            font-weight: 700;
            color: #0B1D3A;
        }

        .price-retail {
            text-align: left;
        }

        .price-wholesale {
            text-align: right;
            padding-left: 8px;
            border-left: 1px solid #E8ECF1;
        }

        .product-stock {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #666;
            margin-bottom: 12px;
            padding: 8px;
            background: #f5f0e8;
            border-radius: 4px;
        }

        .stock-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #4CAF50;
        }

        .stock-indicator.low {
            background: #FF9800;
        }

        .stock-indicator.critical {
            background: #D32F2F;
        }

        .product-actions {
            display: flex;
            gap: 8px;
            margin-top: auto;
        }

        .btn-edit, .btn-delete {
            flex: 1;
            padding: 10px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
            font-family: 'Quicksand', sans-serif;
        }

        .btn-edit {
            background: #0B1D3A;
            color: #F0E4B8;
        }

        .btn-edit:hover {
            background: #1a3a52;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #E8ECF1;
            color: #D32F2F;
            border: 1px solid #D32F2F;
        }

        .btn-delete:hover {
            background: #D32F2F;
            color: white;
            transform: translateY(-2px);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #0B1D3A;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #0B1D3A;
            font-size: 14px;
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #E8ECF1;
            border-radius: 4px;
            font-family: 'Quicksand', sans-serif;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #0B1D3A;
            box-shadow: 0 0 4px rgba(11, 29, 58, 0.2);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            justify-content: flex-end;
        }

        .btn-cancel, .btn-save {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-cancel {
            background: #E8ECF1;
            color: #0B1D3A;
        }

        .btn-cancel:hover {
            background: #D5D9E0;
        }

        .btn-save {
            background: #0B1D3A;
            color: #F0E4B8;
        }

        .btn-save:hover {
            background: #0D2847;
        }

        .alert {
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            font-size: 14px;
        }

        .alert-success {
            background: #D4EDDA;
            color: #155724;
            border: 1px solid #C3E6CB;
        }

        .alert-error {
            background: #F8D7DA;
            color: #721C24;
            border: 1px solid #F5C6CB;
        }

        .no-products {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
        }

        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 15px;
            }

            .product-image-container {
                height: 160px;
            }

            .product-name {
                font-size: 14px;
                min-height: 2.1em;
            }

            .price-value {
                font-size: 14px;
            }

            .products-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .btn-add-product {
                width: 100%;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .modal-content {
                width: 95%;
                margin: 20% auto;
            }
        }

        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }

            .admin-content {
                padding: 20px 10px;
            }

            .product-name {
                font-size: 13px;
            }

            .product-category {
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>SO-CHIMA — Admin Panel</h1>
            <div class="admin-nav">
                <a href="index.php">Dashboard</a>
                <a href="products.php" style="color:#C9A84C">Products</a>
                <a href="sales.php">Sales</a>
                <a href="settings.php">Settings</a>
                <a href="../index.html" target="_blank">View Site</a>
                <button class="btn-logout" onclick="logout()">Logout</button>
            </div>
        </div>

        <div class="admin-content">
            <h2>Products Management</h2>
            <p>Manage your product catalog and inventory.</p>

            <div class="products-section">
                <div id="alert-message"></div>
                
                <div class="products-header">
                    <h3>All Products</h3>
                    <button class="btn-add-product" onclick="openAddProductModal()">+ Add Product</button>
                </div>

                <div id="products-loading" class="loading">Loading products...</div>
                <div id="products-container"></div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <div class="modal-header" id="modalTitle">Add New Product</div>
            
            <form id="productForm" onsubmit="saveProduct(event)">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" id="productName" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Category *</label>
                        <select id="productCategory" required>
                            <option value="">Select Category</option>
                            <option value="Fruits">Fruits</option>
                            <option value="Vegetables">Vegetables</option>
                            <option value="Grains">Grains</option>
                            <option value="Spices">Spices</option>
                            <option value="Dairy">Dairy</option>
                            <option value="Beverages">Beverages</option>
                            <option value="Oils">Oils</option>
                            <option value="Meat">Meat</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Unit *</label>
                        <input type="text" id="productUnit" placeholder="e.g., kg, liters, box">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Price (₦) *</label>
                        <input type="number" id="productPrice" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label>Wholesale Price (₦)</label>
                        <input type="number" id="productWholesalePrice" step="0.01">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Old Price (₦)</label>
                        <input type="number" id="productOldPrice" step="0.01">
                    </div>

                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" id="productStock" value="100" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label>Badge (e.g., New, Hot, Sale)</label>
                    <input type="text" id="productBadge" placeholder="Optional">
                </div>

                <div class="form-group">
                    <label>Image URL</label>
                    <input type="text" id="productImage" placeholder="Optional">
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="closeProductModal()">Cancel</button>
                    <button type="submit" class="btn-save">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentProductId = null;
        let allProducts = [];

        // Load products on page load
        window.addEventListener('load', loadProducts);

        async function loadProducts() {
            try {
                const response = await fetch('../api/products.php', {
                    method: 'GET'
                });
                
                if (!response.ok) throw new Error('Failed to load products');
                
                allProducts = await response.json();
                renderProducts();
            } catch (error) {
                showAlert('Error loading products: ' + error.message, 'error');
                document.getElementById('products-loading').style.display = 'none';
            }
        }

        function renderProducts() {
            const container = document.getElementById('products-container');
            document.getElementById('products-loading').style.display = 'none';

            if (allProducts.length === 0) {
                container.innerHTML = '<div class="no-products">No products found. <a href="#" onclick="openAddProductModal(); return false;">Add your first product</a></div>';
                return;
            }

            let html = '<div class="products-grid">';

            allProducts.forEach(product => {
                const stockLevel = parseInt(product.stock);
                let stockClass = 'stock-indicator';
                if (stockLevel <= 0) stockClass += ' critical';
                else if (stockLevel <= 20) stockClass += ' low';

                html += `<div class="product-card">
                    <div class="product-image-container">
                        ${product.image ? `<img src="${product.image}" class="product-img" alt="${product.name}" onerror="this.src='../img/placeholder.png'">` : '<div style="width:100%; height:100%; background:#f0e4b8; display:flex; align-items:center; justify-content:center; color:#999; font-size:12px;">No Image</div>'}
                    </div>
                    <div class="product-info">
                        <h4 class="product-name">${product.name}</h4>
                        <div class="product-category">${product.category}</div>
                        
                        <div class="product-prices">
                            <div class="price-retail">
                                <div class="price-label">Retail</div>
                                <div class="price-value">₦${parseInt(product.price).toLocaleString('en-NG')}</div>
                            </div>
                            ${product.wholesale_price ? `<div class="price-wholesale">
                                <div class="price-label">Wholesale</div>
                                <div class="price-value">₦${parseInt(product.wholesale_price).toLocaleString('en-NG')}</div>
                            </div>` : ''}
                        </div>

                        <div class="product-stock">
                            <div class="${stockClass}"></div>
                            <span>${stockLevel} in stock</span>
                        </div>

                        <div class="product-actions">
                            <button class="btn-edit" onclick="editProduct(${product.id})">✏️ Edit</button>
                            <button class="btn-delete" onclick="deleteProduct(${product.id}, '${product.name.replace(/'/g, "\\'")}')">🗑️ Delete</button>
                        </div>
                    </div>
                </div>`;
            });

            html += '</div>';
            container.innerHTML = html;
        }

        function openAddProductModal() {
            currentProductId = null;
            document.getElementById('modalTitle').textContent = 'Add New Product';
            document.getElementById('productForm').reset();
            document.getElementById('productModal').style.display = 'block';
        }

        async function editProduct(productId) {
            try {
                const response = await fetch(`../api/products.php?id=${productId}`);
                if (!response.ok) throw new Error('Product not found');
                
                const product = await response.json();
                currentProductId = productId;
                
                document.getElementById('modalTitle').textContent = 'Edit Product';
                document.getElementById('productName').value = product.name;
                document.getElementById('productCategory').value = product.category;
                document.getElementById('productPrice').value = product.price;
                document.getElementById('productWholesalePrice').value = product.wholesale_price || '';
                document.getElementById('productOldPrice').value = product.old_price || '';
                document.getElementById('productUnit').value = product.unit || '';
                document.getElementById('productBadge').value = product.badge || '';
                document.getElementById('productImage').value = product.image || '';
                document.getElementById('productStock').value = product.stock;
                
                document.getElementById('productModal').style.display = 'block';
            } catch (error) {
                showAlert('Error loading product: ' + error.message, 'error');
            }
        }

        async function saveProduct(event) {
            event.preventDefault();

            const productData = {
                name: document.getElementById('productName').value,
                category: document.getElementById('productCategory').value,
                price: document.getElementById('productPrice').value,
                wholesale_price: document.getElementById('productWholesalePrice').value || null,
                old_price: document.getElementById('productOldPrice').value || null,
                unit: document.getElementById('productUnit').value,
                badge: document.getElementById('productBadge').value || null,
                image: document.getElementById('productImage').value || '',
                stock: document.getElementById('productStock').value
            };

            try {
                let response;
                
                if (currentProductId) {
                    // Update existing product
                    productData.id = currentProductId;
                    response = await fetch('../api/products.php', {
                        method: 'PUT',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify(productData)
                    });
                } else {
                    // Create new product
                    response = await fetch('../api/products.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify(productData)
                    });
                }

                if (!response.ok) throw new Error('Failed to save product');
                
                await response.json();
                showAlert(currentProductId ? 'Product updated successfully!' : 'Product created successfully!', 'success');
                closeProductModal();
                loadProducts();
            } catch (error) {
                showAlert('Error saving product: ' + error.message, 'error');
            }
        }

        async function deleteProduct(productId, productName) {
            if (!confirm(`Are you sure you want to delete "${productName}"?`)) return;

            try {
                const response = await fetch(`../api/products.php?id=${productId}`, {
                    method: 'DELETE'
                });

                if (!response.ok) throw new Error('Failed to delete product');
                
                await response.json();
                showAlert('Product deleted successfully!', 'success');
                loadProducts();
            } catch (error) {
                showAlert('Error deleting product: ' + error.message, 'error');
            }
        }

        function closeProductModal() {
            document.getElementById('productModal').style.display = 'none';
            currentProductId = null;
        }

        function showAlert(message, type) {
            const alertDiv = document.getElementById('alert-message');
            alertDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            setTimeout(() => alertDiv.innerHTML = '', 5000);
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                fetch('../api/auth.php', { method: 'DELETE' })
                    .then(() => window.location.href = 'login.php');
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('productModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>

const API_PRODUCTS = 'api/get_products.php';
const API_CATEGORIES = 'api/get_categories.php';

let products = [];
let categories = [
  { id: "all", label: "All Products" },
  { id: "food-staples", label: "Food Staples" },
  { id: "cooking-essentials", label: "Cooking Essentials" },
  { id: "beauty-care", label: "Beauty & Care" },
  { id: "household-supplies", label: "Household Supplies" },
];

let cart = JSON.parse(localStorage.getItem("sochima_cart")) || [];
let currentPage = "home";
let currentCategory = "all";
let wholesaleCategory = "all";
let searchQuery = "";
let wholesaleSearchQuery = "";
let sortBy = "default";
let wholesaleSortBy = "default";
let shopRefreshTimer = null;
let productQtys = {};

// Wholesale booking state
let bookingStep = 1;
let bookingProducts = [];

function saveCart() {
  localStorage.setItem("sochima_cart", JSON.stringify(cart));
}

function saveQtys() {
  localStorage.setItem("sochima_qtys", JSON.stringify(productQtys));
}

function loadQtys() {
  try {
    const saved = localStorage.getItem("sochima_qtys");
    productQtys = saved ? JSON.parse(saved) : {};
  } catch (e) {
    productQtys = {};
  }
}

function getQty(id) {
  return productQtys[id] || 1;
}

function setQty(id, val) {
  if (val < 1) val = 1;
  if (val > 999) val = 999;
  productQtys[id] = val;
  saveQtys();
  renderShop();
  renderWholesale();
}

function incQty(id) {
  setQty(id, getQty(id) + 1);
}

function decQty(id) {
  setQty(id, getQty(id) - 1);
}

async function fetchJSON(url) {
  const res = await fetch(url + '?_=' + Date.now(), { cache: 'no-cache' });
  if (!res.ok) throw new Error('HTTP ' + res.status + ' for ' + url);
  return res.json();
}

async function fetchProducts() {
  try {
    products = await fetchJSON(API_PRODUCTS);
  } catch (e) {
    console.warn('Could not fetch from DB:', e.message);
  }
  renderShop();
  renderWholesale();
  const heroCount = document.getElementById('retail-product-count-hero');
  if (heroCount) heroCount.textContent = products.length;
  const grid = document.getElementById('product-grid');
  if (grid && products.length === 0 && !grid.querySelector('.product-card')) {
    grid.innerHTML = '<div class="no-products"><p>No products loaded yet.</p><p style="font-size:13px;color:#9CA3AF;margin-top:4px">Make sure you have <a href="setup.php" style="color:#C9A84C;font-weight:600">run the database setup</a>.</p></div>';
  }
}

async function fetchCategories() {
  try {
    const data = await fetchJSON(API_CATEGORIES);
    if (data.length) {
      categories = [{ id: "all", label: "All Products" }, ...data];
    }
  } catch (e) {
    console.warn('Could not fetch categories');
  }
}

function startShopRefresh() {
  stopShopRefresh();
  shopRefreshTimer = setInterval(fetchProducts, 5000);
}

function stopShopRefresh() {
  if (shopRefreshTimer) {
    clearInterval(shopRefreshTimer);
    shopRefreshTimer = null;
  }
}

document.addEventListener('visibilitychange', () => {
  if (!document.hidden && (currentPage === 'shop' || currentPage === 'wholesale')) {
    fetchProducts();
  }
});

/* ---------- Navigation ---------- */
function navigate(page) {
  currentPage = page;
  document.querySelectorAll(".page").forEach(p => p.classList.remove("active"));
  const el = document.getElementById(`page-${page}`);
  if (el) el.classList.add("active");
  window.scrollTo({ top: 0, behavior: "smooth" });
  renderCartCount();
  if (page === "shop" || page === "wholesale") {
    fetchProducts();
    startShopRefresh();
  } else {
    stopShopRefresh();
  }
  if (page === "cart") renderCartPage();
}

document.querySelectorAll("[data-nav]").forEach(el => {
  el.addEventListener("click", e => {
    e.preventDefault();
    navigate(el.dataset.nav);
  });
});

/* ---------- Cart Count Badge ---------- */
function renderCartCount() {
  const count = cart.reduce((s, i) => s + i.qty, 0);
  document.querySelectorAll(".cart-count").forEach(el => {
    el.textContent = count;
    el.style.display = count > 0 ? "flex" : "none";
  });
  const stickyCart = document.getElementById("sticky-cart");
  const stickyCount = document.getElementById("sticky-cart-count");
  if (stickyCart && stickyCount) {
    stickyCount.textContent = count;
    stickyCart.style.display = count > 0 ? "flex" : "none";
  }
}

/* ---------- Shared rendering helpers ---------- */
function productCardHTML(p, priceType) {
  const qty = getQty(p.id);
  const mainPrice = priceType === 'wholesale' ? (p.wholesale_price || p.price) : p.price;
  const otherPrice = priceType === 'wholesale' ? p.price : (p.wholesale_price || p.price);
  const mainLabel = priceType === 'wholesale' ? 'Wholesale' : 'Retail';
  const otherLabel = priceType === 'wholesale' ? 'Retail' : 'Wholesale';

  if (priceType === 'wholesale') {
    const stock = p.stock != null ? p.stock : 100;
    const lowStock = stock < 50;
    return `
      <div class="product-card">
        ${p.badge ? `<span class="product-badge">${p.badge}</span>` : ""}
        <div class="product-img-container">
          <div class="product-img">
            <img src="${p.image}" alt="${p.name}" loading="lazy" />
          </div>
          <div class="product-img-overlay"></div>
        </div>
        <div class="product-info">
          <p class="product-unit">${p.unit || ''}</p>
          <h3 class="product-name">${p.name}</h3>
          <span class="wholesale-moq">MOQ: ${Math.max(1, Math.floor(qty * 3))} units</span>
          <span class="wholesale-stock ${lowStock ? 'low-stock' : ''}">Stock: ${stock} units</span>
          <div class="product-pricing">
            <div class="pricing-row main-price-row">
              <span class="price-label">${mainLabel}:</span>
              <span class="product-price">₦${Number(mainPrice).toLocaleString()}</span>
              ${p.old_price ? `<span class="product-old-price">₦${Number(p.old_price).toLocaleString()}</span>` : ""}
            </div>
            <div class="pricing-row other-price-row">
              <span class="price-label">${otherLabel}:</span>
              <span class="product-other-price">₦${Number(otherPrice).toLocaleString()}</span>
            </div>
          </div>
          <div class="qty-controls">
            <button class="qty-btn" onclick="decQty(${p.id});event.stopPropagation()">−</button>
            <input type="number" class="qty-input" value="${qty}" min="1" max="999"
              onchange="setQty(${p.id}, Math.max(1,parseInt(this.value)||1));event.stopPropagation()"
              onclick="event.stopPropagation()" />
            <button class="qty-btn" onclick="incQty(${p.id});event.stopPropagation()">+</button>
          </div>
          <div class="wholesale-actions">
            <button class="btn-request-quote" onclick="addToCart(${p.id}, 'wholesale');event.stopPropagation()">
              Request Quote
            </button>
            <button class="btn-place-wholesale" onclick="openWholesaleBooking();event.stopPropagation()">
              Bulk Order
            </button>
          </div>
        </div>
      </div>
    `;
  }

  const stock = p.stock != null ? p.stock : 100;
  const outOfStock = stock <= 0;

  return `
    <div class="product-card ${outOfStock ? 'out-of-stock' : ''}">
      ${p.badge ? `<span class="product-badge">${p.badge}</span>` : ""}
      ${outOfStock ? '<span class="product-badge out-of-stock-badge">Out of Stock</span>' : ''}
      <div class="product-img-container">
        <div class="product-img">
          <img src="${p.image}" alt="${p.name}" loading="lazy" />
        </div>
        <div class="product-img-overlay"></div>
        ${stock > 0 && stock <= 5 ? `<span class="stock-dot" style="background: #FF9800;">Only ${stock} left</span>` : ''}
        ${stock <= 0 ? `<span class="stock-dot" style="background: #D32F2F;">Out of Stock</span>` : ''}
        ${stock > 5 && stock < 20 ? `<span class="stock-dot" style="background: #FF9800;"></span>` : ''}
        ${stock >= 20 ? `<span class="stock-dot" style="background: #4CAF50;"></span>` : ''}
      </div>
      <div class="product-info">
        <p class="product-unit">${p.unit || ''}</p>
        <h3 class="product-name">${p.name}</h3>
        <div class="product-pricing">
          <div class="pricing-row main-price-row">
            <span class="price-label">${mainLabel}:</span>
            <span class="product-price">₦${Number(mainPrice).toLocaleString()}</span>
            ${p.old_price ? `<span class="product-old-price">₦${Number(p.old_price).toLocaleString()}</span>` : ""}
          </div>
          <div class="pricing-row other-price-row">
            <span class="price-label">${otherLabel}:</span>
            <span class="product-other-price">₦${Number(otherPrice).toLocaleString()}</span>
          </div>
        </div>
        ${!outOfStock ? `
        <div class="qty-controls">
          <button class="qty-btn" onclick="decQty(${p.id});event.stopPropagation()">−</button>
          <input type="number" class="qty-input" value="${qty}" min="1" max="${stock}"
            onchange="setQty(${p.id}, Math.max(1,Math.min(${stock},parseInt(this.value)||1)));event.stopPropagation()"
            onclick="event.stopPropagation()" />
          <button class="qty-btn" onclick="incQty(${p.id});event.stopPropagation()">+</button>
        </div>
        <button class="btn-add-cart" onclick="addToCart(${p.id}, 'retail')" ${outOfStock ? 'disabled' : ''}>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          Add ${qty} to cart
        </button>
        ` : ''}
      </div>
    </div>
  `;
}

function filterProducts(products, category, query, sort) {
  let filtered = [...products];

  if (category !== "all") {
    filtered = filtered.filter(p => p.category === category);
  }
  if (query) {
    const q = query.toLowerCase();
    filtered = filtered.filter(p => p.name.toLowerCase().includes(q) || (p.category && p.category.includes(q)));
  }

  switch (sort) {
    case "price-asc": filtered.sort((a, b) => a.price - b.price); break;
    case "price-desc": filtered.sort((a, b) => b.price - a.price); break;
    case "name": filtered.sort((a, b) => a.name.localeCompare(b.name)); break;
  }

  return filtered;
}

/* ---------- Shop (Retail) ---------- */
function renderShop() {
  const filtered = filterProducts(products, currentCategory, searchQuery, sortBy);
  const grid = document.getElementById("product-grid");
  if (!grid) return;

  grid.innerHTML = filtered.map(p => productCardHTML(p, 'retail')).join("");

  const countEl = document.getElementById("product-count");
  if (countEl) countEl.textContent = `${filtered.length} product${filtered.length !== 1 ? "s" : ""}`;
}

function filterCategory(cat) {
  currentCategory = cat;
  document.querySelectorAll(".shop-sidebar .cat-btn").forEach(b => b.classList.toggle("active", b.dataset.cat === cat));
  const mobileSelect = document.querySelector(".mobile-categories select");
  if (mobileSelect) mobileSelect.value = cat;
  renderShop();
}

function handleSearch(e) {
  searchQuery = e.target.value;
  renderShop();
}

function handleSort(e) {
  sortBy = e.target.value;
  renderShop();
}

/* ---------- Wholesale ---------- */
function renderWholesale() {
  const filtered = filterProducts(products, wholesaleCategory, wholesaleSearchQuery, wholesaleSortBy);
  const grid = document.getElementById("wholesale-grid");
  if (!grid) return;

  grid.innerHTML = filtered.map(p => productCardHTML(p, 'wholesale')).join("");

  if (filtered.length === 0) {
    grid.innerHTML = '<div class="no-products"><p>No wholesale products loaded yet.</p><p style="font-size:13px;color:#9CA3AF;margin-top:4px">Please <a href="setup.php" style="color:#C9A84C;font-weight:600">run the database setup</a> first.</p></div>';
  }

  const countEl = document.getElementById("wholesale-product-count");
  if (countEl) countEl.textContent = `${filtered.length} product${filtered.length !== 1 ? "s" : ""}`;
}

function filterWholesaleCategory(cat) {
  wholesaleCategory = cat;
  document.querySelectorAll("#wholesale-categories .cat-btn").forEach(b => b.classList.toggle("active", b.dataset.cat === cat));
  const mobileSelect = document.getElementById("wholesale-mobile-cat");
  if (mobileSelect) mobileSelect.value = cat;
  renderWholesale();
}

function handleWholesaleSearch(e) {
  wholesaleSearchQuery = e.target.value;
  renderWholesale();
}

function handleWholesaleSort(e) {
  wholesaleSortBy = e.target.value;
  renderWholesale();
}

/* ---------- Cart ---------- */
function addToCart(id, priceType) {
  const product = products.find(p => p.id == id);
  if (!product) return;
  const qty = getQty(id);
  const itemPrice = priceType === 'wholesale' ? (product.wholesale_price || product.price) : product.price;

  const existing = cart.find(i => i.id == id && i._priceType === priceType);
  if (existing) {
    existing.qty += qty;
  } else {
    cart.push({ ...product, price: itemPrice, qty: qty, _priceType: priceType });
  }
  saveCart();
  renderCartCount();
  showToast(`${qty} × ${product.name} added`);
}

function updateQty(id, delta) {
  const item = cart.find(i => i.id == id);
  if (!item) return;
  item.qty += delta;
  if (item.qty <= 0) {
    cart = cart.filter(i => i.id != id);
  }
  saveCart();
  renderCartCount();
  renderCartPage();
}

function removeFromCart(id) {
  cart = cart.filter(i => i.id != id);
  saveCart();
  renderCartCount();
  renderCartPage();
}

function renderCartPage() {
  const container = document.getElementById("cart-items");
  const empty = document.getElementById("cart-empty");
  const summary = document.getElementById("cart-summary");

  if (!container) return;

  if (cart.length === 0) {
    container.innerHTML = "";
    empty.style.display = "block";
    summary.style.display = "none";
    return;
  }

  empty.style.display = "none";
  summary.style.display = "block";

  container.innerHTML = cart.map(item => `
    <div class="cart-item">
      <img src="${item.image}" alt="${item.name}" class="cart-item-img" />
      <div class="cart-item-info">
        <h4>${item.name}</h4>
        <p class="cart-item-unit">${item.unit || ''} ${item._priceType === 'wholesale' ? '<span class="cart-price-type wholesale-tag">Wholesale</span>' : '<span class="cart-price-type">Retail</span>'}</p>
        <p class="cart-item-price">₦${(item.price * item.qty).toLocaleString()} <span class="cart-unit-price">(₦${Number(item.price).toLocaleString()}/ea)</span></p>
      </div>
      <div class="cart-item-qty">
        <button onclick="updateQty(${item.id}, -1)">−</button>
        <span>${item.qty}</span>
        <button onclick="updateQty(${item.id}, 1)">+</button>
      </div>
      <button class="cart-item-remove" onclick="removeFromCart(${item.id})">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
      </button>
    </div>
  `).join("");

  const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
  const delivery = subtotal >= 10000 ? 0 : 500;
  const total = subtotal + delivery;

  document.getElementById("cart-subtotal").textContent = `₦${subtotal.toLocaleString()}`;
  document.getElementById("cart-delivery").textContent = delivery === 0 ? "Free" : `₦${delivery.toLocaleString()}`;
  document.getElementById("cart-total").textContent = `₦${total.toLocaleString()}`;
}

/* ---------- Checkout Modal ---------- */
function openCheckout() {
  document.getElementById("checkout-modal").classList.add("open");
}

function closeCheckout() {
  document.getElementById("checkout-modal").classList.remove("open");
}

document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("checkout-form");
  if (form) {
    form.addEventListener("submit", e => {
      e.preventDefault();
      const name = document.getElementById("c-name").value.trim();
      const phone = document.getElementById("c-phone").value.trim();
      const address = document.getElementById("c-address").value.trim();
      const town = document.getElementById("c-town").value.trim();

      if (!name || !phone || !address || !town) {
        alert("Please fill in all fields");
        return;
      }

      const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
      const delivery = subtotal >= 10000 ? 0 : 500;
      const total = subtotal + delivery;

      const orderItems = cart.map(i => `${i.name} x${i.qty} - ₦${(i.price * i.qty).toLocaleString()}${i._priceType === 'wholesale' ? ' [WHOLESALE]' : ''}`).join("\n");

      const msg = encodeURIComponent(
        `\u{1F6D2} *New Order - SO-CHIMA RESOURCES CONCEPTS*\n\n` +
        `*Customer:* ${name}\n` +
        `*Phone:* ${phone}\n` +
        `*Address:* ${address}, ${town}, Taraba State\n\n` +
        `*Items:*\n${orderItems}\n\n` +
        `Subtotal: ₦${subtotal.toLocaleString()}\n` +
        `Delivery: ${delivery === 0 ? "Free" : "₦" + delivery.toLocaleString()}\n` +
        `*Total: ₦${total.toLocaleString()}*`
      );

      const orderPayload = {
        name, phone, address, town,
        items: cart.map(i => ({ product_id: i.id, name: i.name, price: i.price, qty: i.qty }))
      };

      fetch('api/save_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(orderPayload),
      }).catch(() => {});

      window.open(`https://wa.me/2347076774784?text=${msg}`, "_blank");

      cart = [];
      saveCart();
      renderCartCount();
      closeCheckout();
      navigate("home");
      showToast("Order sent! We'll contact you shortly.");
    });
  }
});

/* ---------- Toast ---------- */
function showToast(msg) {
  const toast = document.getElementById("toast");
  if (!toast) return;
  toast.textContent = msg;
  toast.classList.add("show");
  clearTimeout(toast._timeout);
  toast._timeout = setTimeout(() => toast.classList.remove("show"), 3000);
}

/* ---------- FAQ Toggle ---------- */
function toggleFaq(btn) {
  btn.closest('.faq-item').classList.toggle('open');
}

/* ---------- Order Tracking ---------- */
async function trackOrder() {
  const orderId = document.getElementById('track-order-id').value.trim();
  const phone = document.getElementById('track-phone').value.trim();
  const result = document.getElementById('tracking-result');

  if (!orderId || !phone) {
    result.className = 'tracking-result show';
    result.innerHTML = '<div class="tracking-error">Please enter both Order ID and Phone Number.</div>';
    return;
  }

  try {
    const res = await fetch(`api/track_order.php?order_no=${encodeURIComponent(orderId)}&phone=${encodeURIComponent(phone)}`);
    const data = await res.json();

    if (!res.ok) {
      result.className = 'tracking-result show';
      result.innerHTML = `<div class="tracking-error">${data.error || 'Order not found'}</div>`;
      return;
    }

    const statuses = ['pending-review', 'quote-sent', 'payment-confirmed', 'processing', 'ready-delivery', 'delivered'];
    const statusLabels = {
      'pending-review': 'Pending Review',
      'quote-sent': 'Quote Sent',
      'payment-confirmed': 'Payment Confirmed',
      'processing': 'Processing',
      'ready-delivery': 'Ready for Delivery',
      'delivered': 'Delivered',
      'pending': 'Pending',
      'confirmed': 'Confirmed',
      'ready': 'Ready for Delivery',
    };

    const currentIdx = statuses.indexOf(data.status);
    const isRetail = data.status === 'pending' || data.status === 'confirmed' || data.status === 'ready';

    let timelineSteps;
    if (isRetail || data.status === 'cancelled') {
      const retailStatuses = ['pending', 'confirmed', 'ready', 'delivered'];
      const retailIdx = retailStatuses.indexOf(data.status);
      timelineSteps = retailStatuses.map((s, i) => `
        <div class="tracking-step ${i < retailIdx ? 'completed' : i === retailIdx ? 'active' : ''}">
          <div class="tracking-step-name">${statusLabels[s] || s}</div>
        </div>
      `).join('');
    } else {
      timelineSteps = statuses.map((s, i) => `
        <div class="tracking-step ${i < currentIdx ? 'completed' : i === currentIdx ? 'active' : ''}">
          <div class="tracking-step-name">${statusLabels[s] || s}</div>
          ${s === data.status ? '<div class="tracking-step-date">Current status</div>' : ''}
        </div>
      `).join('');
    }

    result.className = 'tracking-result show';
    result.innerHTML = `
      <div class="tracking-order-header">
        <h3>Order ${data.order_no || '#' + data.id}</h3>
        <span class="status-badge ${data.status}">${statusLabels[data.status] || data.status}</span>
      </div>
      <p style="color:#3A4A6B;font-size:14px;margin-bottom:16px">
        <strong>Customer:</strong> ${data.full_name || data.customer_name}<br>
        <strong>Delivery:</strong> ${data.delivery_address || ''}<br>
        <strong>Total:</strong> ₦${Number(data.total).toLocaleString()}
      </p>
      <div class="tracking-timeline">${timelineSteps}</div>
    `;
  } catch (e) {
    result.className = 'tracking-result show';
    result.innerHTML = '<div class="tracking-error">Unable to track order. Please try again later.</div>';
  }
}

/* ---------- Wholesale Booking ---------- */
function openWholesaleBooking() {
  bookingStep = 1;
  bookingProducts = products.map(p => ({
    ...p,
    _qty: 0,
    _price: p.wholesale_price || p.price,
  }));
  document.getElementById('wholesale-booking-modal').classList.add('open');
  document.getElementById('booking-success').style.display = 'none';
  document.querySelectorAll('.booking-panel').forEach(p => p.classList.remove('active'));
  document.getElementById('booking-step-1').classList.add('active');
  updateBookingSteps();
  renderBookingProducts();
}

function closeWholesaleBooking() {
  document.getElementById('wholesale-booking-modal').classList.remove('open');
}

function updateBookingSteps() {
  document.querySelectorAll('.booking-step').forEach(el => {
    const step = parseInt(el.dataset.step);
    el.classList.toggle('active', step === bookingStep);
    el.classList.toggle('completed', step < bookingStep);
  });
}

function bookingNext(step) {
  if (step === 2) {
    const name = document.getElementById('ws-name').value.trim();
    const phone = document.getElementById('ws-phone').value.trim();
    const address = document.getElementById('ws-address').value.trim();
    if (!name || !phone || !address) {
      showToast('Please fill in all required fields');
      return;
    }
  }
  bookingStep = step;
  document.querySelectorAll('.booking-panel').forEach(p => p.classList.remove('active'));
  document.getElementById(`booking-step-${step}`).classList.add('active');
  updateBookingSteps();
  if (step === 3) renderBookingSummary();
  if (step === 4) renderBookingConfirm();
}

function bookingPrev(step) {
  bookingStep = step;
  document.querySelectorAll('.booking-panel').forEach(p => p.classList.remove('active'));
  document.getElementById(`booking-step-${step}`).classList.add('active');
  updateBookingSteps();
}

function filterBookingProducts(query) {
  renderBookingProducts(query);
}

function renderBookingProducts(query) {
  const container = document.getElementById('booking-products-list');
  if (!container) return;

  let list = bookingProducts;
  if (query) {
    const q = query.toLowerCase();
    list = list.filter(p => p.name.toLowerCase().includes(q));
  }

  container.innerHTML = list.map(p => `
    <div class="booking-product-item">
      <img src="${p.image}" alt="${p.name}" class="booking-product-img" />
      <div class="booking-product-info">
        <div class="booking-product-name">${p.name}</div>
        <div class="booking-product-price">₦${Number(p._price).toLocaleString()}</div>
        <div class="booking-product-unit">${p.unit || ''}</div>
      </div>
      <div class="booking-product-qty">
        <button onclick="updateBookingQty(${p.id}, -1)">−</button>
        <input type="number" value="${p._qty}" min="0" max="999"
          onchange="setBookingQty(${p.id}, parseInt(this.value)||0)" />
        <button onclick="updateBookingQty(${p.id}, 1)">+</button>
      </div>
    </div>
  `).join('');
}

function updateBookingQty(id, delta) {
  const p = bookingProducts.find(x => x.id == id);
  if (!p) return;
  p._qty = Math.max(0, Math.min(999, (p._qty || 0) + delta));
  renderBookingProducts(document.getElementById('ws-product-search')?.value);
}

function setBookingQty(id, val) {
  const p = bookingProducts.find(x => x.id == id);
  if (!p) return;
  p._qty = Math.max(0, Math.min(999, val));
}

function renderBookingSummary() {
  const container = document.getElementById('booking-summary');
  if (!container) return;

  const selected = bookingProducts.filter(p => p._qty > 0);
  const total = selected.reduce((s, p) => s + (p._price || 0) * p._qty, 0);

  container.innerHTML = `
    ${selected.map(p => `
      <div class="booking-summary-item">
        <span>${p.name} × ${p._qty}</span>
        <span><strong>₦${((p._price || 0) * p._qty).toLocaleString()}</strong></span>
      </div>
    `).join('')}
    ${selected.length === 0 ? '<p style="color:#9CA3AF;text-align:center;padding:20px">No products selected. Go back and add items.</p>' : ''}
    <div class="booking-summary-total">
      <span>Estimated Total</span>
      <span>₦${total.toLocaleString()}</span>
    </div>
  `;
}

function renderBookingConfirm() {
  const container = document.getElementById('booking-confirm');
  if (!container) return;

  const selected = bookingProducts.filter(p => p._qty > 0);
  const total = selected.reduce((s, p) => s + (p._price || 0) * p._qty, 0);
  const name = document.getElementById('ws-name').value.trim();
  const business = document.getElementById('ws-business').value.trim();
  const phone = document.getElementById('ws-phone').value.trim();
  const email = document.getElementById('ws-email').value.trim();
  const address = document.getElementById('ws-address').value.trim();

  container.innerHTML = `
    ${selected.map(p => `
      <div class="booking-summary-item">
        <span>${p.name} × ${p._qty}</span>
        <span><strong>₦${((p._price || 0) * p._qty).toLocaleString()}</strong></span>
      </div>
    `).join('')}
    <div class="booking-summary-total">
      <span>Estimated Total</span>
      <span>₦${total.toLocaleString()}</span>
    </div>
    <div class="booking-summary-detail">
      <strong>Customer:</strong> ${name}${business ? ` (${business})` : ''}<br>
      <strong>Phone:</strong> ${phone}<br>
      ${email ? `<strong>Email:</strong> ${email}<br>` : ''}
      <strong>Delivery:</strong> ${address}
    </div>
  `;
}

async function submitWholesaleOrder() {
  const btn = document.getElementById('btn-submit-ws');
  const btnText = document.getElementById('btn-ws-text');
  const btnLoading = document.getElementById('btn-ws-loading');
  btn.disabled = true;
  btnText.style.display = 'none';
  btnLoading.style.display = 'inline';

  const selected = bookingProducts.filter(p => p._qty > 0);
  const name = document.getElementById('ws-name').value.trim();
  const business = document.getElementById('ws-business').value.trim();
  const phone = document.getElementById('ws-phone').value.trim();
  const email = document.getElementById('ws-email').value.trim();
  const address = document.getElementById('ws-address').value.trim();
  const notes = document.getElementById('ws-notes').value.trim();

  const payload = {
    full_name: name,
    business_name: business || '',
    phone,
    email: email || '',
    delivery_address: address,
    notes,
    items: selected.map(p => ({
      product_id: p.id,
      name: p.name,
      price: p._price,
      qty: p._qty,
      unit: p.unit,
    })),
  };

  try {
    const res = await fetch('api/wholesale_order.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    });
    const data = await res.json();

    if (!res.ok) {
      showToast(data.error || 'Failed to submit order');
      btn.disabled = false;
      btnText.style.display = 'inline';
      btnLoading.style.display = 'none';
      return;
    }

    document.getElementById('ws-order-no').textContent = data.order_no;
    document.querySelectorAll('.booking-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('booking-success').style.display = 'block';
    document.getElementById('btn-submit-ws').style.display = 'none';
    showToast(data.message);

    const waMsg = encodeURIComponent(
      `\u{1F4B0} *Wholesale Order Request - SO-CHIMA*\n\n` +
      `*Order ID:* ${data.order_no}\n` +
      `*Customer:* ${name}${business ? ` (${business})` : ''}\n` +
      `*Phone:* ${phone}\n` +
      `*Address:* ${address}\n\n` +
      `*Items:*\n${selected.map(p => `${p.name} x${p._qty} - ₦${((p._price || 0) * p._qty).toLocaleString()}`).join('\n')}\n\n` +
      `*Estimated Total: ₦${selected.reduce((s, p) => s + (p._price || 0) * p._qty, 0).toLocaleString()}*`
    );
    window.open(`https://wa.me/2347076774784?text=${waMsg}`, "_blank");
  } catch (e) {
    showToast('Error submitting order. Please try again.');
    btn.disabled = false;
    btnText.style.display = 'inline';
    btnLoading.style.display = 'none';
  }
}

/* ---------- Init ---------- */
loadQtys();
fetchCategories();
fetchProducts();
renderCartCount();

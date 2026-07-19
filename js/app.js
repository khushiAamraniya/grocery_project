/* ==========================================================================
   ARTISAN GROCER MANAGEMENT SYSTEM - MULTI-PAGE & SPA APPLICATION CONTROLLER
   Supports standalone HTML files, dynamic view rendering, search/filters,
   and cart persistence across all 27 pages.
   ========================================================================== */

class AppController {
  constructor() {
    this.currentMode = 'storefront';
    this.currentView = 'landing';
    this.activeFilterCategory = 'ALL';
    this.activeSearchQuery = '';
    this.appliedCoupon = null;
    this.posCart = [];
  }

  init() {
    this.bindEvents();
    
    // Auto-detect page view from body data attribute
    const pageView = document.body.dataset.page;
    if (pageView) {
      this.currentView = pageView;
    }
    
    this.renderCurrentView();
    this.updateCartBadge();
  }

  bindEvents() {
    document.addEventListener('click', (e) => {
      if (e.target.closest('[data-action="switch-mode"]')) {
        const targetMode = e.target.closest('[data-action="switch-mode"]').dataset.mode;
        this.switchMode(targetMode);
      }
      if (e.target.closest('[data-view]')) {
        const view = e.target.closest('[data-view]').dataset.view;
        this.navigateTo(view);
      }
    });

    const searchInputs = document.querySelectorAll('.global-search-input');
    searchInputs.forEach(input => {
      input.addEventListener('input', (e) => {
        this.activeSearchQuery = e.target.value.toLowerCase();
        if (this.currentView === 'shop') this.renderShopView();
        if (this.currentView === 'admin-products') this.renderAdminProductsView();
      });
    });
  }

  switchMode(mode) {
    if (mode === 'admin') {
      window.location.href = 'admin-dashboard.html';
    } else {
      window.location.href = 'index.html';
    }
  }

  navigateTo(viewName) {
    const targetFile = viewName === 'landing' ? 'index.html' : `${viewName}.html`;
    
    // If standalone HTML file exists, navigate directly
    if (window.location.pathname.endsWith(targetFile)) {
      this.currentView = viewName;
      this.renderCurrentView();
    } else {
      window.location.href = targetFile;
    }
  }

  renderCurrentView() {
    const viewContainer = document.getElementById('main-view-container') || document.getElementById('admin-view-container');
    if (!viewContainer) return;

    switch (this.currentView) {
      // Storefront Views
      case 'landing': this.renderLandingView(); break;
      case 'shop': this.renderShopView(); break;
      case 'product-detail': this.renderProductDetailView(); break;
      case 'cart': this.renderCartView(); break;
      case 'checkout': this.renderCheckoutView(); break;
      case 'customer-dashboard': this.renderCustomerDashboardView(); break;
      case 'login': this.renderAuthView('login'); break;
      case 'register': this.renderAuthView('register'); break;
      case 'forgot-password': this.renderAuthView('forgot'); break;

      // Admin SaaS Views
      case 'admin-dashboard': this.renderAdminDashboardView(); break;
      case 'admin-products': this.renderAdminProductsView(); break;
      case 'admin-categories': this.renderAdminCategoriesView(); break;
      case 'admin-brands': this.renderAdminBrandsView(); break;
      case 'admin-orders': this.renderAdminOrdersView(); break;
      case 'admin-customers': this.renderAdminCustomersView(); break;
      case 'admin-inventory': this.renderAdminInventoryView(); break;
      case 'admin-suppliers': this.renderAdminSuppliersView(); break;
      case 'admin-purchases': this.renderAdminPurchasesView(); break;
      case 'admin-reports': this.renderAdminReportsView(); break;
      case 'admin-analytics': this.renderAdminAnalyticsView(); break;
      case 'admin-employees': this.renderAdminEmployeesView(); break;
      case 'admin-coupons': this.renderAdminCouponsView(); break;
      case 'admin-offers': this.renderAdminOffersView(); break;
      case 'admin-reviews': this.renderAdminReviewsView(); break;
      case 'admin-notifications': this.renderAdminNotificationsView(); break;
      case 'admin-settings': this.renderAdminSettingsView(); break;
      case 'admin-profile': this.renderAdminProfileView(); break;

      default: this.renderLandingView(); break;
    }
  }

  /* ================= STOREFRONT RENDERERS ================= */
  renderLandingView() {
    const products = Store.get('products');
    const categories = Store.get('categories');

    const container = document.getElementById('main-view-container');
    if (!container) return;

    container.innerHTML = `
      <!-- Hero Section -->
      <section class="hero-section">
        <div class="hero-banner glass-card">
          <div>
            <span class="hero-tag">✨ Artisan Grocery Collection</span>
            <h1 class="hero-title">Hand-Harvested Organic & Daily Essentials.</h1>
            <p class="hero-subtitle">Experience fresh produce directly sourced from local sustainable farms with 100% cold-chain guaranteed delivery.</p>
            <div class="hero-cta-group">
              <a href="shop.html" class="btn btn-terracotta btn-lg">
                <i class="ri-shopping-bag-line"></i> Explore Marketplace
              </a>
              <a href="admin-dashboard.html" class="btn btn-secondary btn-lg">
                <i class="ri-dashboard-line"></i> Launch Admin Portal
              </a>
            </div>
          </div>
          <div class="hero-image-box">
            <div class="hero-image-circle">🍇</div>
          </div>
        </div>
      </section>

      <!-- Categories Section -->
      <section class="section-container">
        <div class="section-header">
          <div>
            <h2 class="heading-lg">Tactile Market Categories</h2>
            <p class="text-muted">Explore our curated selection of fresh goods</p>
          </div>
          <a href="shop.html" class="btn btn-ghost">View All <i class="ri-arrow-right-line"></i></a>
        </div>
        <div class="category-card-grid">
          ${categories.map(c => `
            <div class="category-item-card glass-card" onclick="window.location.href='shop.html'">
              <div class="category-icon-wrapper"><span>${c.icon}</span></div>
              <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 0.2rem;">${c.name}</h3>
              <p class="text-muted" style="font-size: 0.8rem; font-weight: 600;">${c.itemCount} Fresh Items</p>
            </div>
          `).join('')}
        </div>
      </section>

      <!-- Featured Products Grid -->
      <section class="section-container">
        <div class="section-header">
          <div>
            <h2 class="heading-lg">Featured Artisanal Goods</h2>
            <p class="text-muted">Top picks harvested fresh for today</p>
          </div>
          <a href="shop.html" class="btn btn-ghost">Browse Store <i class="ri-arrow-right-line"></i></a>
        </div>
        <div class="product-grid">
          ${products.slice(0, 4).map(p => Components.renderProductCard(p)).join('')}
        </div>
      </section>

      <!-- Why Choose Us -->
      <section class="section-container">
        <div class="glass-card" style="padding: 3.5rem 2.5rem;">
          <div style="text-align: center; max-width: 650px; margin: 0 auto 3rem auto;">
            <h2 class="heading-lg">Why Choose Artisan Market?</h2>
            <p class="text-muted">We combine neighborhood artisanal care with enterprise SaaS quality.</p>
          </div>
          <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; text-align: center;">
            <div>
              <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--color-primary-light); color: var(--color-primary-dark); display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin: 0 auto 1rem auto;"><i class="ri-plant-line"></i></div>
              <h3 class="heading-sm">100% Organic Sourced</h3>
              <p class="text-muted" style="font-size: 0.88rem; margin-top: 0.5rem;">Direct farm partnerships with verified organic certifications.</p>
            </div>
            <div>
              <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--color-terracotta-light); color: var(--color-accent-terracotta); display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin: 0 auto 1rem auto;"><i class="ri-truck-line"></i></div>
              <h3 class="heading-sm">Cold Chain Guaranteed</h3>
              <p class="text-muted" style="font-size: 0.88rem; margin-top: 0.5rem;">Temperature-controlled delivery keeping goods farm fresh.</p>
            </div>
            <div>
              <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--color-amber-light); color: var(--color-accent-amber); display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin: 0 auto 1rem auto;"><i class="ri-shield-check-line"></i></div>
              <h3 class="heading-sm">Inventory Precision</h3>
              <p class="text-muted" style="font-size: 0.88rem; margin-top: 0.5rem;">Real-time inventory tracking ensuring product availability.</p>
            </div>
          </div>
        </div>
      </section>
    `;
  }

  renderShopView() {
    let products = Store.get('products');
    const categories = Store.get('categories');

    const container = document.getElementById('main-view-container');
    if (!container) return;

    if (this.activeFilterCategory !== 'ALL') {
      products = products.filter(p => p.category.toLowerCase().includes(this.activeFilterCategory.toLowerCase()));
    }
    if (this.activeSearchQuery) {
      products = products.filter(p => p.name.toLowerCase().includes(this.activeSearchQuery));
    }

    container.innerHTML = `
      <div class="shop-layout">
        <div class="filter-sidebar glass-card">
          <h3 class="filter-title"><i class="ri-filter-3-line"></i> Filter Products</h3>
          <div class="filter-group">
            <h4 style="font-size: 0.85rem; font-weight: 700; margin-bottom: 0.75rem;">Categories</h4>
            <div class="filter-checkbox-list">
              <label class="filter-checkbox-item">
                <input type="radio" name="cat" ${this.activeFilterCategory === 'ALL' ? 'checked' : ''} onclick="App.filterCategory('ALL')"> All Categories
              </label>
              ${categories.map(c => `
                <label class="filter-checkbox-item">
                  <input type="radio" name="cat" ${this.activeFilterCategory === c.name ? 'checked' : ''} onclick="App.filterCategory('${c.name}')"> ${c.name} (${c.itemCount})
                </label>
              `).join('')}
            </div>
          </div>
        </div>

        <div>
          <div class="view-header-row" style="margin-bottom: 1.5rem;">
            <div>
              <h2 class="heading-lg">Artisanal Store Marketplace</h2>
              <p class="text-muted">Showing ${products.length} fresh grocery items</p>
            </div>
            <select class="artisan-select">
              <option>Sort by: Featured</option>
              <option>Price: Low to High</option>
              <option>Price: High to Low</option>
            </select>
          </div>
          <div class="product-grid">
            ${products.length === 0 ? '<p class="text-muted" style="grid-column: 1/-1; padding: 3rem; text-align: center;">No items match your selected filters.</p>' : ''}
            ${products.map(p => Components.renderProductCard(p)).join('')}
          </div>
        </div>
      </div>
    `;
  }

  renderProductDetailView() {
    const products = Store.get('products');
    const product = products[0];

    const container = document.getElementById('main-view-container');
    if (!container) return;

    container.innerHTML = `
      <div class="product-detail-container">
        <div class="product-gallery glass-card">
          <div class="main-product-display">${product.icon}</div>
          <div style="display: flex; gap: 1rem;">
            <div style="font-size: 2.5rem; background: var(--color-bg-subtle); padding: 0.5rem; border-radius: 12px;">${product.icon}</div>
            <div style="font-size: 2.5rem; background: var(--color-bg-subtle); padding: 0.5rem; border-radius: 12px;">🍃</div>
          </div>
        </div>

        <div class="glass-card">
          <div style="display: flex; gap: 0.5rem; margin-bottom: 0.75rem;">
            ${Components.renderBadge(product.badge)}
            ${Components.renderBadge("ORGANIC")}
          </div>
          <h1 class="heading-xl" style="margin-bottom: 0.5rem;">${product.name}</h1>
          <p class="text-muted" style="margin-bottom: 1rem;">Brand: <strong>${product.brand}</strong> | Barcode: #${product.barcode}</p>
          <div style="font-size: 2.2rem; font-weight: 800; color: var(--color-accent-terracotta); margin-bottom: 1.5rem;">
            $${product.price.toFixed(2)} <span style="font-size: 1rem; color: var(--color-text-muted);">/ ${product.unit}</span>
          </div>

          <p style="margin-bottom: 1.8rem; font-size: 0.95rem; color: var(--color-text-muted);">${product.description}</p>

          <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
            <button class="btn btn-terracotta btn-lg" style="flex: 1;" onclick="App.handleAddToCart('${product.id}')">
              <i class="ri-shopping-bag-line"></i> Add to Cart
            </button>
            <a href="checkout.html" class="btn btn-primary btn-lg" style="flex: 1;">Buy Now</a>
          </div>

          <h3 class="heading-sm">Nutrition Information (Per Serving)</h3>
          <div class="nutrition-grid">
            <div class="nutrition-box"><div class="val">70</div><div class="lbl">Calories</div></div>
            <div class="nutrition-box"><div class="val">6g</div><div class="lbl">Protein</div></div>
            <div class="nutrition-box"><div class="val">5g</div><div class="lbl">Fat</div></div>
            <div class="nutrition-box"><div class="val">0g</div><div class="lbl">Sugar</div></div>
          </div>
        </div>
      </div>
    `;
  }

  renderCartView() {
    const cartItems = Store.getCart();
    const subtotal = cartItems.reduce((sum, i) => sum + (i.product.price * i.qty), 0);
    const tax = subtotal * 0.05;
    const discount = this.appliedCoupon ? (this.appliedCoupon.type === 'PERCENT' ? subtotal * (this.appliedCoupon.discount / 100) : this.appliedCoupon.discount) : 0;
    const grandTotal = Math.max(0, subtotal + tax - discount);

    const container = document.getElementById('main-view-container');
    if (!container) return;

    container.innerHTML = `
      <div class="cart-layout">
        <div class="cart-items-table glass-card">
          <div class="view-header-row" style="margin-bottom: 1rem;">
            <h2 class="heading-md"><i class="ri-shopping-cart-line"></i> Shopping Cart (${cartItems.length} items)</h2>
            <button class="btn btn-ghost btn-sm" onclick="Store.clearCart(); App.renderCartView(); App.updateCartBadge();">Clear Cart</button>
          </div>

          ${cartItems.length === 0 ? `
            <div style="text-align: center; padding: 4rem 1rem;">
              <div style="font-size: 4rem; margin-bottom: 1rem;">🧺</div>
              <h3 class="heading-md">Your cart is currently empty</h3>
              <p class="text-muted" style="margin-bottom: 1.5rem;">Explore our fresh marketplace to add goods.</p>
              <a href="shop.html" class="btn btn-terracotta">Explore Shop</a>
            </div>
          ` : cartItems.map(item => `
            <div class="cart-item-row">
              <div class="cart-item-info">
                <div class="cart-item-img">${item.product.icon}</div>
                <div>
                  <h4 style="font-size: 1rem; font-weight: 700;">${item.product.name}</h4>
                  <p class="text-muted" style="font-size: 0.8rem;">$${item.product.price.toFixed(2)} / ${item.product.unit}</p>
                </div>
              </div>
              <div style="display: flex; align-items: center; gap: 2rem;">
                <div class="quantity-control">
                  <button class="qty-btn" onclick="App.handleUpdateQty('${item.product.id}', ${item.qty - 1})">-</button>
                  <span style="font-weight: 800; font-size: 0.9rem; width: 24px; text-align: center;">${item.qty}</span>
                  <button class="qty-btn" onclick="App.handleUpdateQty('${item.product.id}', ${item.qty + 1})">+</button>
                </div>
                <span style="font-size: 1.1rem; font-weight: 800; color: var(--color-primary-dark);">$${(item.product.price * item.qty).toFixed(2)}</span>
                <button class="btn btn-ghost btn-sm" style="color: var(--color-accent-terracotta);" onclick="App.handleUpdateQty('${item.product.id}', 0)"><i class="ri-delete-bin-line"></i></button>
              </div>
            </div>
          `).join('')}
        </div>

        ${cartItems.length > 0 ? `
          <div class="order-summary-card glass-card">
            <h3 class="heading-md" style="margin-bottom: 1.25rem;">Order Summary</h3>
            <div class="summary-row"><span>Subtotal</span><strong>$${subtotal.toFixed(2)}</strong></div>
            <div class="summary-row"><span>Estimated Tax (5%)</span><strong>$${tax.toFixed(2)}</strong></div>
            ${discount > 0 ? `<div class="summary-row" style="color: var(--color-accent-terracotta);"><span>Coupon Discount</span><strong>-$${discount.toFixed(2)}</strong></div>` : ''}
            <div class="summary-row total"><span>Grand Total</span><strong style="color: var(--color-accent-terracotta);">$${grandTotal.toFixed(2)}</strong></div>

            <div style="margin: 1.5rem 0;">
              <div class="input-wrapper">
                <input type="text" id="coupon-input" class="artisan-input artisan-input-rect" placeholder="Promo code (e.g. ARTISAN10)" value="${this.appliedCoupon ? this.appliedCoupon.code : ''}">
                <button class="btn btn-primary btn-sm" style="position: absolute; right: 5px;" onclick="App.applyCoupon()">Apply</button>
              </div>
            </div>

            <a href="checkout.html" class="btn btn-terracotta" style="width: 100%; text-align: center;">
              Proceed to Checkout <i class="ri-arrow-right-line"></i>
            </a>
          </div>
        ` : ''}
      </div>
    `;
  }

  renderCheckoutView() {
    const cartItems = Store.getCart();
    const subtotal = cartItems.reduce((sum, i) => sum + (i.product.price * i.qty), 0);
    const grandTotal = subtotal * 1.05;

    const container = document.getElementById('main-view-container');
    if (!container) return;

    container.innerHTML = `
      <div style="max-width: 1100px; margin: 2rem auto; padding: 0 2rem;">
        <h2 class="heading-lg" style="margin-bottom: 1.5rem;">Secure Checkout</h2>
        <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 2rem;">
          <div class="glass-card">
            <h3 class="heading-md" style="margin-bottom: 1.25rem;"><i class="ri-map-pin-line"></i> Shipping Address</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
              <input type="text" class="artisan-input artisan-input-rect" placeholder="First Name" value="Elena">
              <input type="text" class="artisan-input artisan-input-rect" placeholder="Last Name" value="Ross">
              <input type="email" class="artisan-input artisan-input-rect" placeholder="Email Address" value="elena.ross@example.com" style="grid-column: 1/-1;">
              <input type="text" class="artisan-input artisan-input-rect" placeholder="Street Address" value="742 Evergreen Terrace" style="grid-column: 1/-1;">
            </div>

            <h3 class="heading-md" style="margin-bottom: 1.25rem;"><i class="ri-bank-card-line"></i> Payment Method</h3>
            <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
              <button class="btn btn-secondary" style="flex: 1; border-color: var(--color-primary-dark);"><i class="ri-visa-line"></i> Credit Card</button>
              <button class="btn btn-secondary" style="flex: 1;"><i class="ri-qr-code-line"></i> UPI / Wallet</button>
            </div>
            <button class="btn btn-terracotta btn-lg" style="width: 100%;" onclick="App.handlePlaceOrder()">Place Order ($${grandTotal.toFixed(2)})</button>
          </div>

          <div class="order-summary-card glass-card">
            <h3 class="heading-md" style="margin-bottom: 1rem;">Order Items</h3>
            ${cartItems.map(item => `
              <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; font-size: 0.9rem;">
                <span>${item.product.name} (x${item.qty})</span>
                <strong>$${(item.product.price * item.qty).toFixed(2)}</strong>
              </div>
            `).join('')}
            <div class="summary-row total"><span>Total</span><strong>$${grandTotal.toFixed(2)}</strong></div>
          </div>
        </div>
      </div>
    `;
  }

  renderCustomerDashboardView() {
    const orders = Store.get('orders');
    const container = document.getElementById('main-view-container');
    if (!container) return;

    container.innerHTML = `
      <div class="customer-dashboard-grid">
        <div class="dashboard-nav-card glass-card">
          <div class="dash-nav-item active"><i class="ri-shopping-bag-3-line"></i> My Orders</div>
          <div class="dash-nav-item"><i class="ri-heart-line"></i> Wishlist</div>
          <div class="dash-nav-item"><i class="ri-map-pin-line"></i> Saved Addresses</div>
          <div class="dash-nav-item"><i class="ri-notification-3-line"></i> Notifications</div>
          <div class="dash-nav-item"><i class="ri-user-settings-line"></i> Account Settings</div>
        </div>
        <div>
          <h2 class="heading-lg" style="margin-bottom: 1.5rem;">Customer Account Dashboard</h2>
          <div class="glass-card">
            <h3 class="heading-md" style="margin-bottom: 1rem;">Recent Orders</h3>
            ${Components.renderTable(['Order ID', 'Date', 'Items', 'Total', 'Payment', 'Status'], orders, (o) => `
              <tr>
                <td><strong>${o.id}</strong></td>
                <td>${o.date}</td>
                <td>${o.itemsCount} items</td>
                <td><strong>$${o.total.toFixed(2)}</strong></td>
                <td>${o.paymentMethod}</td>
                <td>${Components.renderBadge(o.status)}</td>
              </tr>
            `)}
          </div>
        </div>
      </div>
    `;
  }

  renderAuthView(type) {
    const defaultRole = this.selectedAuthRole || 'Customer';
    const roleCredentials = {
      'Customer': { email: 'elena.ross@example.com', pass: 'customer123', redirect: 'index.html' },
      'Store Manager': { email: 'marcus.v@artisangrocer.com', pass: 'manager123', redirect: 'admin-dashboard.html' },
      'Admin': { email: 'alex.mercer@artisangrocer.com', pass: 'admin123', redirect: 'admin-dashboard.html' },
      'Staff': { email: 'david.m@example.com', pass: 'staff123', redirect: 'admin-products.html' }
    };

    const activeCreds = roleCredentials[defaultRole] || roleCredentials['Customer'];
    const container = document.getElementById('main-view-container');
    if (!container) return;

    container.innerHTML = `
      <div class="auth-page-bg">
        <span class="auth-floating-particle p1">🍎</span>
        <span class="auth-floating-particle p2">🥑</span>
        <span class="auth-floating-particle p3">🥖</span>
        <span class="auth-floating-particle p4">🥛</span>
        <span class="auth-floating-particle p5">🧀</span>
        <span class="auth-floating-particle p6">🍯</span>

        <div class="auth-card">
          <div class="auth-brand-logo-animated"><i class="ri-shopping-basket-fill"></i></div>
          <h2 class="heading-lg" style="margin-bottom: 0.3rem;">${type === 'login' ? 'Artisan Sign In' : (type === 'register' ? 'Join Artisan Market' : 'Reset Password')}</h2>
          <p class="text-muted" style="margin-bottom: 1.5rem; font-size: 0.88rem;">Select your role to access your portal</p>

          ${type === 'login' ? `
            <div class="auth-role-tabs">
              <button class="role-tab-btn ${defaultRole === 'Customer' ? 'active' : ''}" onclick="App.selectAuthRole('Customer')">Customer</button>
              <button class="role-tab-btn ${defaultRole === 'Store Manager' ? 'active' : ''}" onclick="App.selectAuthRole('Store Manager')">Manager</button>
              <button class="role-tab-btn ${defaultRole === 'Admin' ? 'active' : ''}" onclick="App.selectAuthRole('Admin')">Admin</button>
              <button class="role-tab-btn ${defaultRole === 'Staff' ? 'active' : ''}" onclick="App.selectAuthRole('Staff')">Staff</button>
            </div>
          ` : ''}

          <form id="auth-form" onsubmit="event.preventDefault(); window.location.href='${activeCreds.redirect}';">
            <div class="animated-input-group">
              <label><i class="ri-mail-line"></i> Email Address</label>
              <div class="input-wrapper">
                <input type="email" class="artisan-input artisan-input-rect" required value="${activeCreds.email}">
              </div>
            </div>

            ${type !== 'forgot' ? `
              <div class="animated-input-group">
                <label><i class="ri-lock-2-line"></i> Password</label>
                <div class="input-with-toggle">
                  <input type="password" id="auth-password-input" class="artisan-input artisan-input-rect" required value="${activeCreds.pass}">
                  <i class="ri-eye-line password-toggle-icon" id="pwd-toggle-icon" onclick="App.togglePasswordVisibility()"></i>
                </div>
              </div>
            ` : ''}

            <button type="submit" class="btn btn-terracotta btn-lg btn-shimmer" style="width: 100%; margin-top: 1rem;">
              <span>${type === 'login' ? `Sign In as ${defaultRole}` : 'Submit'}</span>
              <i class="ri-arrow-right-line"></i>
            </button>
          </form>
        </div>
      </div>
    `;
  }

  selectAuthRole(roleName) {
    this.selectedAuthRole = roleName;
    this.renderAuthView('login');
  }

  togglePasswordVisibility() {
    const input = document.getElementById('auth-password-input');
    const icon = document.getElementById('pwd-toggle-icon');
    if (!input || !icon) return;

    if (input.type === 'password') {
      input.type = 'text';
      icon.className = 'ri-eye-off-line password-toggle-icon';
    } else {
      input.type = 'password';
      icon.className = 'ri-eye-line password-toggle-icon';
    }
  }

  /* ================= SAAS ADMIN RENDERERS ================= */
  renderAdminDashboardView() {
    const stats = Store.getDashboardStats();
    const container = document.getElementById('admin-view-container');
    if (!container) return;

    container.innerHTML = `
      <div class="view-header-row">
        <div class="view-header-title">
          <h1>Market Overview</h1>
          <p>Welcome back, Marcus. Here's what's happening at the market today.</p>
        </div>
      </div>

      <div class="kpi-cards-grid">
        <div class="kpi-card glass-card">
          <div class="kpi-card-header"><div class="kpi-icon-box"><i class="ri-wallet-3-line"></i></div><span class="badge badge-farm-fresh">+12%</span></div>
          <div class="kpi-title-lbl">TODAY'S SALES</div>
          <div class="kpi-value-num">$${stats.sales}</div>
        </div>
        <div class="kpi-card glass-card">
          <div class="kpi-card-header"><div class="kpi-icon-box green"><i class="ri-box-3-line"></i></div><span class="badge badge-neutral">12 New</span></div>
          <div class="kpi-title-lbl">ACTIVE PRODUCTS</div>
          <div class="kpi-value-num">${stats.activeProducts}</div>
        </div>
        <div class="kpi-card glass-card">
          <div class="kpi-card-header"><div class="kpi-icon-box urgent"><i class="ri-alarm-warning-line"></i></div><span class="badge badge-urgent">Urgent</span></div>
          <div class="kpi-title-lbl">LOW STOCK ITEMS</div>
          <div class="kpi-value-num">${stats.lowStockItems}</div>
        </div>
        <div class="kpi-card glass-card">
          <div class="kpi-card-header"><div class="kpi-icon-box green"><i class="ri-user-heart-line"></i></div><span class="badge badge-farm-fresh">85 Online</span></div>
          <div class="kpi-title-lbl">DAILY CUSTOMERS</div>
          <div class="kpi-value-num">${stats.customers}</div>
        </div>
      </div>

      <div class="analytics-grid-two-col">
        <div class="chart-card glass-card">
          <div class="chart-card-header"><h3>Sales Performance</h3></div>
          <div id="sales-chart-container" class="chart-canvas-container"></div>
        </div>
        <div class="chart-card glass-card">
          <div class="chart-card-header"><h3>Inventory Mix</h3></div>
          <div id="inventory-donut-container"></div>
        </div>
      </div>
    `;

    setTimeout(() => {
      ArtisanCharts.renderSalesAreaChart("sales-chart-container");
      ArtisanCharts.renderInventoryDonut("inventory-donut-container");
    }, 50);
  }

  renderAdminProductsView() {
    let products = Store.get('products');
    const container = document.getElementById('admin-view-container');
    if (!container) return;

    container.innerHTML = `
      <div class="view-header-row">
        <div class="view-header-title"><h1>All Products</h1><p>Manage store catalog and live stock levels.</p></div>
        <button class="btn btn-terracotta" onclick="App.openAddProductModal()"><i class="ri-add-line"></i> Add New Product</button>
      </div>
      ${Components.renderTable(['Product ID', 'Product Name', 'Category', 'Brand', 'Price', 'Quantity', 'Expiry', 'Barcode'], products, (p) => `
        <tr>
          <td>#${p.id}</td>
          <td><strong>${p.icon} ${p.name}</strong></td>
          <td>${p.category}</td>
          <td>${p.brand}</td>
          <td><strong>$${p.price.toFixed(2)}</strong></td>
          <td><span style="background: var(--color-bg-subtle); padding: 0.2rem 0.6rem; border-radius: 99px;">${p.quantity}</span></td>
          <td>${p.expiry}</td>
          <td>${p.barcode}</td>
        </tr>
      `)}
    `;
  }

  renderAdminCategoriesView() {
    const categories = Store.get('categories');
    const container = document.getElementById('admin-view-container');
    if (!container) return;

    container.innerHTML = `
      <div class="view-header-row"><div class="view-header-title"><h1>Market Sections</h1><p>Organize products into groups.</p></div></div>
      <div class="market-category-grid">
        ${categories.map(c => Components.renderMarketCategoryCard(c)).join('')}
      </div>
    `;
  }

  renderAdminBrandsView() { this.renderSimpleAdminTable('Brand Management', 'brands', ['ID', 'Logo', 'Name', 'Country', 'Rating']); }
  renderAdminOrdersView() { this.renderSimpleAdminTable('Order Management', 'orders', ['ID', 'Customer', 'Items', 'Total', 'Payment', 'Status']); }
  renderAdminCustomersView() { this.renderSimpleAdminTable('Customer Directory', 'customers', ['ID', 'Name', 'Email', 'Orders', 'Spent', 'Points']); }
  renderAdminInventoryView() { this.renderAdminProductsView(); }
  renderAdminSuppliersView() { this.renderSimpleAdminTable('Supplier Management', 'suppliers', ['ID', 'Company', 'Contact', 'Email', 'Category']); }
  renderAdminPurchasesView() { this.renderSimpleAdminTable('Purchase Orders', 'purchases', ['PO ID', 'Supplier', 'Date', 'Amount', 'Status']); }
  renderAdminReportsView() {
    const c = document.getElementById('admin-view-container');
    if (c) c.innerHTML = `<div class="glass-card" style="padding: 3rem; text-align: center;"><h2>Sales Reports & PDF Statement</h2><p class="text-muted">Net profit: $142,850.00</p></div>`;
  }
  renderAdminAnalyticsView() { this.renderAdminDashboardView(); }
  renderAdminEmployeesView() { this.renderSimpleAdminTable('Employees', 'employees', ['ID', 'Name', 'Role', 'Email', 'Shift']); }
  renderAdminCouponsView() { this.renderSimpleAdminTable('Coupons', 'coupons', ['Code', 'Discount', 'Type', 'Min Spend', 'Status']); }
  renderAdminOffersView() {
    const c = document.getElementById('admin-view-container');
    if (c) c.innerHTML = `<div class="glass-card" style="padding: 2rem;"><h2>Seasonal Offers & Deals</h2><p class="text-muted">20% OFF all organic fruits</p></div>`;
  }
  renderAdminReviewsView() {
    const c = document.getElementById('admin-view-container');
    if (c) c.innerHTML = `<div class="glass-card" style="padding: 2rem;"><h2>Customer Reviews</h2><p>"Best organic apples in town!" ★★★★★</p></div>`;
  }
  renderAdminNotificationsView() {
    const c = document.getElementById('admin-view-container');
    if (c) c.innerHTML = `<div class="glass-card" style="padding: 2rem;"><h2>Notifications</h2><p>Low stock warning: Farm Fresh Eggs</p></div>`;
  }
  renderAdminSettingsView() {
    const c = document.getElementById('admin-view-container');
    if (c) c.innerHTML = `<div class="glass-card" style="padding: 2rem; max-width: 500px;"><h2>Store Settings</h2><div class="form-group"><label class="form-label">Store Name</label><input type="text" class="artisan-input artisan-input-rect" value="Artisan Market Management System"></div></div>`;
  }
  renderAdminProfileView() {
    const c = document.getElementById('admin-view-container');
    if (c) c.innerHTML = `<div class="glass-card" style="padding: 2rem; text-align: center;"><h2>Alex Mercer</h2><p class="text-muted">MARKET ADMIN</p></div>`;
  }

  renderSimpleAdminTable(title, entity, cols) {
    const items = Store.get(entity);
    const container = document.getElementById('admin-view-container');
    if (!container) return;

    container.innerHTML = `
      <div class="view-header-row"><div class="view-header-title"><h1>${title}</h1></div></div>
      <div class="glass-card">
        ${Components.renderTable(cols, items, (item) => `
          <tr>
            ${Object.values(item).slice(0, cols.length).map(v => `<td>${v}</td>`).join('')}
          </tr>
        `)}
      </div>
    `;
  }

  handleAddToCart(productId) {
    Store.addToCart(productId, 1);
    this.updateCartBadge();
    Components.showToast("Item added to cart!");
  }

  handleUpdateQty(productId, qty) {
    Store.updateCartQty(productId, qty);
    this.renderCartView();
    this.updateCartBadge();
  }

  applyCoupon() {
    const code = document.getElementById("coupon-input").value.trim().toUpperCase();
    const coupon = Store.get('coupons').find(c => c.code === code && c.active);
    if (coupon) {
      this.appliedCoupon = coupon;
      Components.showToast(`Coupon ${code} applied!`);
      this.renderCartView();
    } else {
      Components.showToast("Invalid coupon code", true);
    }
  }

  handlePlaceOrder() {
    Store.clearCart();
    this.updateCartBadge();
    Components.showToast("Order placed successfully!");
    window.location.href = "customer-dashboard.html";
  }

  updateCartBadge() {
    const cart = Store.getCart();
    const count = cart.reduce((sum, i) => sum + i.qty, 0);
    const badge = document.getElementById('cart-badge-count');
    if (badge) badge.innerText = count;
  }

  filterCategory(catName) {
    this.activeFilterCategory = catName;
    if (!window.location.pathname.endsWith('shop.html')) {
      window.location.href = 'shop.html';
    } else {
      this.renderShopView();
    }
  }

  openQuickBillPOS() {
    const products = Store.get('products');
    this.posCart = [];

    const modalBody = `
      <div class="pos-container">
        <div class="pos-products-selector">
          <h4 style="margin-bottom: 0.75rem;">Select Items to Scan</h4>
          <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem;">
            ${products.map(p => `
              <div class="artisan-card-subtle" style="cursor: pointer;" onclick="App.addPOSTerminalItem('${p.id}')">
                <div style="display: flex; align-items: center; gap: 0.6rem;">
                  <span style="font-size: 1.6rem;">${p.icon}</span>
                  <div>
                    <strong style="font-size: 0.85rem; display: block;">${p.name}</strong>
                    <span style="font-size: 0.8rem; color: #C84B24; font-weight: 800;">$${p.price.toFixed(2)}</span>
                  </div>
                </div>
              </div>
            `).join('')}
          </div>
        </div>
        <div id="pos-receipt-area">
          ${Components.renderPOSReceipt(this.posCart)}
        </div>
      </div>
    `;

    this.showCustomModal("Artisan POS Quick Bill Terminal", modalBody);
  }

  addPOSTerminalItem(productId) {
    const prod = Store.get('products').find(p => p.id === productId);
    if (!prod) return;
    const existing = this.posCart.find(i => i.product.id === productId);
    if (existing) {
      existing.qty++;
    } else {
      this.posCart.push({ product: prod, qty: 1 });
    }
    document.getElementById('pos-receipt-area').innerHTML = Components.renderPOSReceipt(this.posCart);
  }

  handlePOSCheckout() {
    if (this.posCart.length === 0) {
      Components.showToast("Please add items to bill first", true);
      return;
    }
    Components.showToast("POS Sale Completed! Invoice printed.", false);
    this.closeCustomModal();
  }

  openAddProductModal() {
    const body = `
      <div style="display: flex; flex-direction: column; gap: 1rem;">
        <div class="form-group"><label class="form-label">Product Name</label><input type="text" id="new-p-name" class="artisan-input artisan-input-rect" placeholder="e.g. Organic Strawberries"></div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
          <div class="form-group"><label class="form-label">Category</label><input type="text" id="new-p-cat" class="artisan-input artisan-input-rect" value="Produce"></div>
          <div class="form-group"><label class="form-label">Price ($)</label><input type="number" id="new-p-price" class="artisan-input artisan-input-rect" value="4.99"></div>
        </div>
      </div>
    `;
    const footer = `
      <button class="btn btn-secondary" onclick="App.closeCustomModal()">Cancel</button>
      <button class="btn btn-terracotta" onclick="App.saveNewProduct()">Save Product</button>
    `;
    this.showCustomModal("Add New Grocery Product", body, footer);
  }

  saveNewProduct() {
    const name = document.getElementById('new-p-name').value;
    const cat = document.getElementById('new-p-cat').value;
    const price = parseFloat(document.getElementById('new-p-price').value);

    if (!name) return;

    Store.add('products', {
      id: "PRD-" + Math.floor(1000 + Math.random() * 9000),
      name,
      category: cat,
      brand: "Local Farm",
      price,
      quantity: 50,
      minThreshold: 10,
      unit: "1 pk",
      rating: 5.0,
      status: "In Stock",
      badge: "FARM FRESH",
      icon: "🥬",
      expiry: "2026-08-30",
      barcode: String(Math.floor(1000000000 + Math.random() * 9000000000)),
      organic: true
    });

    Components.showToast("Product created successfully!");
    this.closeCustomModal();
    this.renderAdminProductsView();
  }

  showCustomModal(title, bodyHTML, footerHTML = '') {
    let overlay = document.getElementById("custom-modal-overlay");
    if (!overlay) {
      overlay = document.createElement("div");
      overlay.id = "custom-modal-overlay";
      overlay.className = "modal-overlay";
      document.body.appendChild(overlay);
    }

    overlay.innerHTML = `
      <div class="modal-container">
        <div class="modal-header">
          <h3 class="heading-md">${title}</h3>
          <button class="btn btn-ghost btn-sm" onclick="App.closeCustomModal()"><i class="ri-close-line" style="font-size: 1.4rem;"></i></button>
        </div>
        <div class="modal-body">${bodyHTML}</div>
        ${footerHTML ? `<div class="modal-footer">${footerHTML}</div>` : ''}
      </div>
    `;

    setTimeout(() => overlay.classList.add("active"), 10);
  }

  closeCustomModal() {
    const overlay = document.getElementById("custom-modal-overlay");
    if (overlay) {
      overlay.classList.remove("active");
    }
  }
}

const App = new AppController();
document.addEventListener('DOMContentLoaded', () => App.init());

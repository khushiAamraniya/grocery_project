/* ==========================================================================
   ARTISAN GROCERY - REUSABLE COMPONENT BUILDERS
   Dynamically generates UI cards, tables, badges, modals, and POS components
   ========================================================================== */

const Components = {
  // Render Badge Pill
  renderBadge(text, type = "organic") {
    const classMap = {
      "ORGANIC": "badge-organic",
      "FARM FRESH": "badge-farm-fresh",
      "LOW STOCK": "badge-urgent",
      "EXPIRING SOON": "badge-expiring",
      "COLD CHAIN": "badge-cold-chain",
      "DAILY BAKED": "badge-farm-fresh",
      "Completed": "badge-completed",
      "Processing": "badge-cold-chain",
      "Pending": "badge-warning"
    };
    const cls = classMap[text] || "badge-neutral";
    return `<span class="badge ${cls}">${text}</span>`;
  },

  // Storefront Product Card
  renderProductCard(product) {
    return `
      <div class="product-card">
        <div class="product-badge-overlay">
          ${product.organic ? this.renderBadge("ORGANIC") : ""}
          ${product.badge ? this.renderBadge(product.badge) : ""}
        </div>
        <div class="product-image-container">
          <span>${product.icon || '🛍️'}</span>
        </div>
        <div>
          <p class="product-category-name">${product.category}</p>
          <h3 class="product-title">${product.name}</h3>
          <div class="product-rating">
            <i class="ri-star-fill"></i>
            <span>${product.rating || '4.9'} (24 reviews)</span>
          </div>
        </div>
        <div class="product-card-footer">
          <div>
            <span class="product-price">$${product.price.toFixed(2)}</span>
            <span class="product-price-unit">/ ${product.unit}</span>
          </div>
          <button class="btn btn-terracotta btn-sm" onclick="App.handleAddToCart('${product.id}')">
            <i class="ri-shopping-bag-line"></i> Add
          </button>
        </div>
      </div>
    `;
  },

  // Market Sections Category Card matching uploaded screenshot
  renderMarketCategoryCard(cat) {
    const colorClass = cat.tag === "COLD CHAIN" ? "amber" : (cat.tag === "ORGANIC" || cat.tag === "FARM FRESH" ? "green" : "");
    return `
      <div class="market-cat-card">
        <div class="market-cat-icon ${colorClass}">
          <span>${cat.icon}</span>
        </div>
        <h3 class="heading-md" style="margin-bottom: 0.4rem;">${cat.name}</h3>
        <div style="display: flex; gap: 0.5rem; align-items: center;">
          <span style="font-size: 0.75rem; font-weight: 800; color: #162A21; background: #F3EFE6; padding: 0.2rem 0.6rem; border-radius: 99px;">${cat.itemCount} ITEMS</span>
          ${this.renderBadge(cat.tag)}
        </div>
        <div class="stock-progress-bar">
          <div class="progress-fill" style="width: ${cat.stockPercent}%; background: ${cat.stockPercent < 30 ? '#C84B24' : '#052E1C'};"></div>
        </div>
        <p style="font-size: 0.72rem; font-weight: 700; color: #63756A;">${cat.stockPercent}% In Stock ${cat.stockPercent < 30 ? '- Low' : ''}</p>
      </div>
    `;
  },

  // Admin Data Table Renderer
  renderTable(columns, data, rowRenderer) {
    return `
      <div class="artisan-table-container">
        <table class="artisan-table">
          <thead>
            <tr>
              ${columns.map(col => `<th>${col}</th>`).join('')}
            </tr>
          </thead>
          <tbody>
            ${data.map(item => rowRenderer(item)).join('')}
          </tbody>
        </table>
      </div>
    `;
  },

  // Quick Bill POS Drawer Component
  renderPOSReceipt(cartItems, discount = 0) {
    const subtotal = cartItems.reduce((sum, item) => sum + (item.product.price * item.qty), 0);
    const tax = subtotal * 0.05;
    const finalTotal = Math.max(0, subtotal + tax - discount);

    return `
      <div class="pos-billing-receipt">
        <div>
          <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid #ECE7DB; margin-bottom: 1rem;">
            <h3 style="font-size: 1.1rem; font-weight: 800; color: #052E1C;"><i class="ri-receipt-line"></i> Quick Receipt</h3>
            <span style="font-size: 0.75rem; font-weight: 700; color: #63756A;">POS #${Math.floor(1000 + Math.random() * 9000)}</span>
          </div>

          <div style="max-height: 260px; overflow-y: auto; margin-bottom: 1rem;">
            ${cartItems.length === 0 ? '<p class="text-muted" style="text-align: center; padding: 2rem;">No items in bill</p>' : ''}
            ${cartItems.map(item => `
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                <div>
                  <strong style="font-size: 0.9rem;">${item.product.name}</strong>
                  <div style="font-size: 0.78rem; color: #63756A;">$${item.product.price.toFixed(2)} x ${item.qty}</div>
                </div>
                <div style="font-weight: 800; color: #052E1C;">$${(item.product.price * item.qty).toFixed(2)}</div>
              </div>
            `).join('')}
          </div>
        </div>

        <div>
          <div style="border-top: 1px solid #ECE7DB; padding-top: 0.75rem;">
            <div class="summary-row"><span>Subtotal</span><strong>$${subtotal.toFixed(2)}</strong></div>
            <div class="summary-row"><span>Tax (5%)</span><strong>$${tax.toFixed(2)}</strong></div>
            ${discount > 0 ? `<div class="summary-row" style="color: #C84B24;"><span>Discount</span><strong>-$${discount.toFixed(2)}</strong></div>` : ''}
            <div class="summary-row total"><span>Total Payable</span><strong style="color: #C84B24;">$${finalTotal.toFixed(2)}</strong></div>
          </div>
          <button class="btn btn-terracotta" style="width: 100%; margin-top: 1rem;" onclick="App.handlePOSCheckout()">
            <i class="ri-check-double-line"></i> Complete Payment ($${finalTotal.toFixed(2)})
          </button>
        </div>
      </div>
    `;
  },

  // Toast Notification Trigger
  showToast(message, isTerracotta = false) {
    let container = document.getElementById("toast-container");
    if (!container) {
      container = document.createElement("div");
      container.id = "toast-container";
      container.className = "toast-container";
      document.body.appendChild(container);
    }

    const toast = document.createElement("div");
    toast.className = `toast ${isTerracotta ? 'toast-terracotta' : ''}`;
    toast.innerHTML = `<i class="${isTerracotta ? 'ri-fire-line' : 'ri-checkbox-circle-fill'}"></i> ${message}`;
    container.appendChild(toast);

    setTimeout(() => {
      toast.remove();
    }, 3500);
  }
};

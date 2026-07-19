/* ==========================================================================
   ARTISAN GROCERY STORE - CENTRAL DATA STORE & LOCAL STORAGE ENGINE
   Manages all 27 domain entities with persistent state.
   ========================================================================== */

const INITIAL_DATA = {
  products: [
    { id: "PRD-9021", name: "Farm Fresh Brown Eggs (12pk)", category: "Dairy & Eggs", brand: "Sunrise Farms", price: 6.49, originalPrice: 7.99, quantity: 12, minThreshold: 15, unit: "12 pcs", rating: 4.9, status: "Low Stock", badge: "LOW STOCK", icon: "🥚", expiry: "2026-08-05", barcode: "0123456789", organic: true, description: "Pasture-raised, organic brown eggs rich in Omega-3 sourced daily from local happy hens." },
    { id: "PRD-8842", name: "Rustic Sourdough Loaf", category: "Bakery", brand: "Stone Mill Artisans", price: 8.00, originalPrice: 9.50, quantity: 45, minThreshold: 20, unit: "500g", rating: 4.8, status: "Expiring Soon", badge: "EXPIRING SOON", icon: "🍞", expiry: "Today", barcode: "9876543210", organic: false, description: "Slow-fermented 36-hour wild yeast sourdough baked in stone hearth ovens." },
    { id: "PRD-7715", name: "Honeycrisp Apples (3lb)", category: "Produce", brand: "Valley Orchards", price: 12.50, originalPrice: 14.00, quantity: 112, minThreshold: 30, unit: "3 lb bag", rating: 5.0, status: "In Stock", badge: "FARM FRESH", icon: "🍎", expiry: "2026-08-12", barcode: "5566778899", organic: true, description: "Crisp, sweet, and juicy hand-picked organic Honeycrisp apples." },
    { id: "PRD-4450", name: "Cold Pressed Olive Oil", category: "Pantry", brand: "Medina Groves", price: 24.00, originalPrice: 28.00, quantity: 28, minThreshold: 10, unit: "750ml", rating: 4.9, status: "In Stock", badge: "ORGANIC", icon: "🫒", expiry: "2027-01-15", barcode: "1122334455", organic: true, description: "First cold-pressed extra virgin olive oil harvested from single-estate olives." },
    { id: "PRD-3321", name: "Artisanal Cheddar Block", category: "Dairy & Eggs", brand: "Pure Cow", price: 9.20, originalPrice: 11.00, quantity: 64, minThreshold: 15, unit: "250g", rating: 4.7, status: "In Stock", badge: "COLD CHAIN", icon: "🧀", expiry: "2026-09-20", barcode: "3344556677", organic: false, description: "Aged 18 months raw milk artisanal cheddar with complex nutty undertones." },
    { id: "PRD-1290", name: "Organic Wildflower Honey", category: "Pantry", brand: "Green Earth", price: 14.50, originalPrice: 16.50, quantity: 50, minThreshold: 12, unit: "450g", rating: 4.9, status: "In Stock", badge: "ORGANIC", icon: "🍯", expiry: "2028-06-30", barcode: "8899001122", organic: true, description: "Unfiltered 100% pure raw wildflower honey collected by local beekeepers." },
    { id: "PRD-6019", name: "Fresh Avocados (4pk)", category: "Produce", brand: "Valley Orchards", price: 5.99, originalPrice: 7.50, quantity: 8, minThreshold: 15, unit: "4 pack", rating: 4.6, status: "Low Stock", badge: "LOW STOCK", icon: "🥑", expiry: "2026-07-28", barcode: "7788990011", organic: true, description: "Creamy Hass avocados ready to eat, rich in healthy mono-unsaturated fats." },
    { id: "PRD-5520", name: "Whole Grain Oat Milk", category: "Beverages", brand: "Green Earth", price: 4.80, originalPrice: 5.50, quantity: 95, minThreshold: 25, unit: "1L", rating: 4.8, status: "In Stock", badge: "COLD CHAIN", icon: "🥛", expiry: "2026-08-30", barcode: "9900112233", organic: true, description: "Creamy plant-based oat milk with zero added sugar or artificial preservatives." }
  ],

  categories: [
    { id: "CAT-01", name: "Fruits", itemCount: 124, tag: "ORGANIC", stockPercent: 80, icon: "🍎", status: "In Stock" },
    { id: "CAT-02", name: "Vegetables", itemCount: 86, tag: "FARM FRESH", stockPercent: 50, icon: "🥬", status: "Moderate" },
    { id: "CAT-03", name: "Dairy", itemCount: 42, tag: "COLD CHAIN", stockPercent: 100, icon: "🥛", status: "Full Stock" },
    { id: "CAT-04", name: "Bakery", itemCount: 31, tag: "DAILY BAKED", stockPercent: 25, icon: "🥐", status: "Low Stock" },
    { id: "CAT-05", name: "Pantry", itemCount: 150, tag: "ORGANIC", stockPercent: 90, icon: "🫒", status: "Full Stock" },
    { id: "CAT-06", name: "Beverages", itemCount: 65, tag: "COLD CHAIN", stockPercent: 70, icon: "🧃", status: "In Stock" }
  ],

  brands: [
    { id: "BRD-01", name: "Sunrise Farms", country: "United States", productCount: 28, logo: "🚜", rating: 4.9 },
    { id: "BRD-02", name: "Stone Mill Artisans", country: "Canada", productCount: 14, logo: "🌾", rating: 4.8 },
    { id: "BRD-03", name: "Valley Orchards", country: "United States", productCount: 42, logo: "🌳", rating: 5.0 },
    { id: "BRD-04", name: "Medina Groves", country: "Spain", productCount: 19, logo: "🫒", rating: 4.9 },
    { id: "BRD-05", name: "Green Earth", country: "Germany", productCount: 33, logo: "🌱", rating: 4.7 }
  ],

  orders: [
    { id: "ORD-9910", customer: "Elena Ross", itemsCount: 4, total: 42.15, status: "Completed", paymentMethod: "Credit Card", time: "2 mins ago", date: "2026-07-19" },
    { id: "ORD-9909", customer: "David Miller", itemsCount: 2, total: 18.50, status: "Completed", paymentMethod: "UPI", time: "15 mins ago", date: "2026-07-19" },
    { id: "ORD-9908", customer: "Sarah Jenkins", itemsCount: 6, total: 84.20, status: "Processing", paymentMethod: "Credit Card", time: "40 mins ago", date: "2026-07-19" },
    { id: "ORD-9907", customer: "Marcus Vance", itemsCount: 1, total: 12.50, status: "Pending", paymentMethod: "Cash on Delivery", time: "2 hours ago", date: "2026-07-19" }
  ],

  customers: [
    { id: "CUST-101", name: "Elena Ross", email: "elena.ross@example.com", phone: "+1 555-0192", totalOrders: 14, totalSpent: 640.50, status: "VIP", loyaltyPoints: 450 },
    { id: "CUST-102", name: "David Miller", email: "david.m@example.com", phone: "+1 555-0183", totalOrders: 8, totalSpent: 310.20, status: "Active", loyaltyPoints: 210 },
    { id: "CUST-103", name: "Sarah Jenkins", email: "sarah.j@example.com", phone: "+1 555-0174", totalOrders: 22, totalSpent: 1120.00, status: "VIP", loyaltyPoints: 890 },
    { id: "CUST-104", name: "Marcus Vance", email: "marcus.v@example.com", phone: "+1 555-0165", totalOrders: 3, totalSpent: 95.80, status: "Active", loyaltyPoints: 60 }
  ],

  suppliers: [
    { id: "SUP-01", name: "Organic Green Produce Ltd", contact: "John Smith", email: "orders@organicgreen.com", phone: "+1 800-555-01", category: "Fresh Produce", activeOrders: 3 },
    { id: "SUP-02", name: "Dairy Craft Co.", contact: "Anna Becker", email: "supply@dairycraft.com", phone: "+1 800-555-02", category: "Dairy & Cold Chain", activeOrders: 1 },
    { id: "SUP-03", name: "Golden Wheat Millers", contact: "Robert Paul", email: "sales@goldenwheat.com", phone: "+1 800-555-03", category: "Bakery & Flour", activeOrders: 2 }
  ],

  purchases: [
    { id: "PO-401", supplier: "Organic Green Produce Ltd", date: "2026-07-15", itemsCount: 500, amount: 2450.00, status: "Delivered" },
    { id: "PO-402", supplier: "Dairy Craft Co.", date: "2026-07-18", itemsCount: 200, amount: 1180.00, status: "In Transit" }
  ],

  employees: [
    { id: "EMP-01", name: "Alex Mercer", role: "Store Manager / Admin", email: "alex.mercer@artisangrocer.com", status: "Active", shift: "Morning (8am - 4pm)" },
    { id: "EMP-02", name: "Sarah Jenkins", role: "Head Cashier", email: "sarah.cashier@artisangrocer.com", status: "Active", shift: "Full Day" },
    { id: "EMP-03", name: "David Ross", role: "Inventory Supervisor", email: "david.stock@artisangrocer.com", status: "Active", shift: "Evening (4pm - 12am)" }
  ],

  coupons: [
    { code: "ARTISAN10", discount: 10, type: "PERCENT", minSpend: 30.00, active: true, usageCount: 142 },
    { code: "FRESH20", discount: 20, type: "FLAT", minSpend: 100.00, active: true, usageCount: 68 },
    { code: "WELCOME5", discount: 5, type: "FLAT", minSpend: 15.00, active: true, usageCount: 310 }
  ],

  notifications: [
    { id: "NOTIF-01", type: "stock", title: "Low Stock Alert: Farm Fresh Brown Eggs", time: "10 mins ago", unread: true },
    { id: "NOTIF-02", type: "order", title: "New Order #ORD-9910 received ($42.15)", time: "25 mins ago", unread: true },
    { id: "NOTIF-03", type: "system", title: "Daily Sales Report Generated for July 18", time: "5 hours ago", unread: false }
  ],

  cart: [
    { productId: "PRD-9021", qty: 2 },
    { productId: "PRD-8842", qty: 1 }
  ],

  wishlist: ["PRD-7715", "PRD-4450"]
};

class DataStore {
  constructor() {
    this.initStore();
  }

  initStore() {
    if (!localStorage.getItem("artisan_grocer_db")) {
      localStorage.setItem("artisan_grocer_db", JSON.stringify(INITIAL_DATA));
    }
  }

  getDB() {
    return JSON.parse(localStorage.getItem("artisan_grocer_db")) || INITIAL_DATA;
  }

  saveDB(data) {
    localStorage.setItem("artisan_grocer_db", JSON.stringify(data));
  }

  // Generic Getters
  get(entity) {
    const db = this.getDB();
    return db[entity] || [];
  }

  // Generic Add / Edit / Delete
  add(entity, item) {
    const db = this.getDB();
    if (!db[entity]) db[entity] = [];
    db[entity].unshift(item);
    this.saveDB(db);
    return item;
  }

  update(entity, id, updatedFields) {
    const db = this.getDB();
    if (db[entity]) {
      const index = db[entity].findIndex(i => i.id === id || i.code === id);
      if (index !== -1) {
        db[entity][index] = { ...db[entity][index], ...updatedFields };
        this.saveDB(db);
        return db[entity][index];
      }
    }
    return null;
  }

  delete(entity, id) {
    const db = this.getDB();
    if (db[entity]) {
      db[entity] = db[entity].filter(i => i.id !== id && i.code !== id);
      this.saveDB(db);
    }
  }

  // Cart Management
  getCart() {
    const db = this.getDB();
    const products = db.products;
    return (db.cart || []).map(c => {
      const prod = products.find(p => p.id === c.productId);
      return { ...c, product: prod };
    }).filter(item => item.product);
  }

  addToCart(productId, qty = 1) {
    const db = this.getDB();
    if (!db.cart) db.cart = [];
    const existing = db.cart.find(c => c.productId === productId);
    if (existing) {
      existing.qty += qty;
    } else {
      db.cart.push({ productId, qty });
    }
    this.saveDB(db);
  }

  updateCartQty(productId, qty) {
    const db = this.getDB();
    if (qty <= 0) {
      db.cart = db.cart.filter(c => c.productId !== productId);
    } else {
      const item = db.cart.find(c => c.productId === productId);
      if (item) item.qty = qty;
    }
    this.saveDB(db);
  }

  clearCart() {
    const db = this.getDB();
    db.cart = [];
    this.saveDB(db);
  }

  // Statistics Calculator
  getDashboardStats() {
    const db = this.getDB();
    const totalSales = db.orders.reduce((sum, o) => sum + o.total, 0);
    const activeProducts = db.products.length;
    const lowStockItems = db.products.filter(p => p.quantity <= p.minThreshold).length;
    const totalCustomers = db.customers.length;

    return {
      sales: totalSales.toFixed(2),
      activeProducts,
      lowStockItems,
      customers: totalCustomers
    };
  }
}

const Store = new DataStore();

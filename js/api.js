/**
 * Grocery Store API Client Helper
 * Connects Frontend JS components with PHP Backend REST API
 */

const API_BASE_URL = window.location.origin + '/backend/api';

const API = {
    async request(endpoint, method = 'GET', body = null, isFormData = false) {
        const options = {
            method: method.toUpperCase(),
            headers: {}
        };

        if (body) {
            if (isFormData) {
                options.body = body;
            } else {
                options.headers['Content-Type'] = 'application/json';
                options.body = JSON.stringify(body);
            }
        }

        try {
            const response = await fetch(`${API_BASE_URL}/${endpoint}`, options);
            const data = await response.json();
            return data;
        } catch (error) {
            console.error(`API Error [${endpoint}]:`, error);
            return { success: false, message: 'Network or server error occurred.' };
        }
    },

    // Auth APIs
    auth: {
        login: (credentials) => API.request('auth/login.php', 'POST', credentials),
        logout: () => API.request('auth/logout.php', 'POST'),
        me: () => API.request('auth/me.php', 'GET')
    },

    // Dashboard API
    dashboard: {
        getMetrics: () => API.request('dashboard/index.php', 'GET')
    },

    // Products APIs
    products: {
        getAll: (params = '') => API.request(`products/index.php${params ? '?' + params : ''}`, 'GET'),
        getById: (id) => API.request(`products/index.php?id=${id}`, 'GET'),
        create: (formData) => API.request('products/index.php', 'POST', formData, true),
        update: (id, formData) => API.request(`products/index.php?id=${id}`, 'POST', formData, true),
        delete: (id) => API.request(`products/index.php?id=${id}`, 'DELETE')
    },

    // Categories APIs
    categories: {
        getAll: (params = '') => API.request(`categories/index.php${params ? '?' + params : ''}`, 'GET'),
        getById: (id) => API.request(`categories/index.php?id=${id}`, 'GET'),
        create: (data) => API.request('categories/index.php', 'POST', data),
        update: (id, data) => API.request(`categories/index.php?id=${id}`, 'PUT', data),
        delete: (id) => API.request(`categories/index.php?id=${id}`, 'DELETE')
    },

    // Inventory APIs
    inventory: {
        getAll: () => API.request('inventory/index.php', 'GET'),
        adjust: (data) => API.request('inventory/index.php', 'POST', data),
        getHistory: (productId = 0) => API.request(`inventory/index.php?action=history${productId ? '&product_id=' + productId : ''}`, 'GET')
    },

    // Customers APIs
    customers: {
        getAll: (params = '') => API.request(`customers/index.php${params ? '?' + params : ''}`, 'GET'),
        getById: (id) => API.request(`customers/index.php?id=${id}`, 'GET'),
        create: (data) => API.request('customers/index.php', 'POST', data),
        update: (id, data) => API.request(`customers/index.php?id=${id}`, 'PUT', data),
        delete: (id) => API.request(`customers/index.php?id=${id}`, 'DELETE')
    },

    // Suppliers APIs
    suppliers: {
        getAll: (params = '') => API.request(`suppliers/index.php${params ? '?' + params : ''}`, 'GET'),
        getById: (id) => API.request(`suppliers/index.php?id=${id}`, 'GET'),
        create: (data) => API.request('suppliers/index.php', 'POST', data),
        update: (id, data) => API.request(`suppliers/index.php?id=${id}`, 'PUT', data),
        delete: (id) => API.request(`suppliers/index.php?id=${id}`, 'DELETE')
    },

    // Orders APIs
    orders: {
        getAll: (params = '') => API.request(`orders/index.php${params ? '?' + params : ''}`, 'GET'),
        getById: (id) => API.request(`orders/index.php?id=${id}`, 'GET'),
        create: (data) => API.request('orders/index.php', 'POST', data),
        updateStatus: (id, statusData) => API.request(`orders/index.php?id=${id}`, 'PUT', statusData),
        delete: (id) => API.request(`orders/index.php?id=${id}`, 'DELETE')
    }
};

window.GroceryAPI = API;

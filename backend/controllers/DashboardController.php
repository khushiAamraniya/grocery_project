<?php
/**
 * Dashboard Controller
 * Grocery Store Management System
 */

namespace Controllers;

use Config\Database;
use Helpers\Response;
use PDO;

class DashboardController {
    private PDO $conn;

    public function __construct() {
        $this->conn = (new Database())->getConnection();
    }

    public function index(): void {
        // 1. Total Counts
        $totalProducts = (int)$this->conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $totalCategories = (int)$this->conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        $totalOrders = (int)$this->conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        $totalCustomers = (int)$this->conn->query("SELECT COUNT(*) FROM customers")->fetchColumn();

        // 2. Today's & Monthly Sales
        $todaySales = (float)($this->conn->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE DATE(created_at) = CURDATE() AND order_status != 'Cancelled'")->fetchColumn());
        $monthlySales = (float)($this->conn->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) AND order_status != 'Cancelled'")->fetchColumn());

        // 3. Recent Orders (Latest 5)
        $stmtRecent = $this->conn->query("SELECT o.id, o.order_number, c.full_name as customer_name, o.total_amount, o.order_status, o.payment_status, o.created_at
                                           FROM orders o
                                           LEFT JOIN customers c ON o.customer_id = c.id
                                           ORDER BY o.id DESC LIMIT 5");
        $recentOrders = $stmtRecent->fetchAll();

        // 4. Low Stock & Out of Stock Products
        $stmtLowStock = $this->conn->query("SELECT id, sku, name, quantity, min_threshold FROM products WHERE quantity <= min_threshold AND quantity > 0 LIMIT 10");
        $lowStockProducts = $stmtLowStock->fetchAll();

        $stmtOutOfStock = $this->conn->query("SELECT id, sku, name, quantity FROM products WHERE quantity = 0 LIMIT 10");
        $outOfStockProducts = $stmtOutOfStock->fetchAll();

        // 5. Revenue Chart Data (Last 7 Days)
        $chartSql = "SELECT DATE(created_at) as sale_date, COALESCE(SUM(total_amount), 0) as daily_revenue
                     FROM orders
                     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND order_status != 'Cancelled'
                     GROUP BY DATE(created_at)
                     ORDER BY sale_date ASC";
        $revenueChartData = $this->conn->query($chartSql)->fetchAll();

        Response::success("Dashboard metrics retrieved", [
            'metrics' => [
                'total_products' => $totalProducts,
                'total_categories' => $totalCategories,
                'total_orders' => $totalOrders,
                'total_customers' => $totalCustomers,
                'today_sales' => $todaySales,
                'monthly_sales' => $monthlySales,
                'low_stock_count' => count($lowStockProducts),
                'out_of_stock_count' => count($outOfStockProducts)
            ],
            'recent_orders' => $recentOrders,
            'low_stock_products' => $lowStockProducts,
            'out_of_stock_products' => $outOfStockProducts,
            'revenue_chart_data' => $revenueChartData
        ]);
    }
}

<?php
/**
 * Inventory Model
 * Grocery Store Management System
 */

namespace Models;

use PDO;

class Inventory {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getInventoryList(): array {
        $sql = "SELECT i.*, p.name as product_name, p.sku, p.unit, p.status as product_status, c.name as category_name
                FROM inventory i
                JOIN products p ON i.product_id = p.id
                LEFT JOIN categories c ON p.category_id = c.id
                ORDER BY i.stock_quantity ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function adjustStock(int $productId, string $changeType, int $quantity, ?string $reason, ?int $createdBy): bool {
        $this->conn->beginTransaction();

        try {
            // Get current stock
            $stmt = $this->conn->prepare("SELECT stock_quantity, min_threshold FROM inventory WHERE product_id = :pid FOR UPDATE");
            $stmt->execute(['pid' => $productId]);
            $inv = $stmt->fetch();

            if (!$inv) {
                // Insert if not exists
                $this->conn->prepare("INSERT INTO inventory (product_id, stock_quantity) VALUES (:pid, 0)")->execute(['pid' => $productId]);
                $currentQty = 0;
                $minThreshold = 10;
            } else {
                $currentQty = (int)$inv['stock_quantity'];
                $minThreshold = (int)$inv['min_threshold'];
            }

            if ($changeType === 'Increase') {
                $newQty = $currentQty + $quantity;
            } elseif ($changeType === 'Decrease') {
                $newQty = max(0, $currentQty - $quantity);
            } else { // Adjustment
                $newQty = max(0, $quantity);
            }

            // Determine status
            $status = 'In Stock';
            if ($newQty == 0) {
                $status = 'Out of Stock';
            } elseif ($newQty <= $minThreshold) {
                $status = 'Low Stock';
            }

            // Update inventory
            $updateInv = $this->conn->prepare("UPDATE inventory SET stock_quantity = :qty WHERE product_id = :pid");
            $updateInv->execute(['qty' => $newQty, 'pid' => $productId]);

            // Update product
            $updateProd = $this->conn->prepare("UPDATE products SET quantity = :qty, status = :status WHERE id = :pid");
            $updateProd->execute(['qty' => $newQty, 'status' => $status, 'pid' => $productId]);

            // Record stock history
            $histSql = "INSERT INTO stock_history (product_id, change_type, quantity, reason, created_by)
                        VALUES (:pid, :type, :qty, :reason, :created_by)";
            $histStmt = $this->conn->prepare($histSql);
            $histStmt->execute([
                'pid' => $productId,
                'type' => $changeType,
                'qty' => $quantity,
                'reason' => $reason,
                'created_by' => $createdBy
            ]);

            $this->conn->commit();
            return true;
        } catch (\Exception $e) {
            $this->conn->rollBack();
            error_log("Stock adjustment error: " . $e->getMessage());
            return false;
        }
    }

    public function getStockHistory(int $productId = 0): array {
        $sql = "SELECT sh.*, p.name as product_name, p.sku, a.full_name as admin_name
                FROM stock_history sh
                JOIN products p ON sh.product_id = p.id
                LEFT JOIN admins a ON sh.created_by = a.id";
        $params = [];

        if ($productId > 0) {
            $sql .= " WHERE sh.product_id = :pid";
            $params['pid'] = $productId;
        }

        $sql .= " ORDER BY sh.id DESC LIMIT 100";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getLowStockAlerts(): array {
        $sql = "SELECT p.id, p.sku, p.name, p.quantity, p.min_threshold, c.name as category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.quantity <= p.min_threshold AND p.quantity > 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getOutOfStockAlerts(): array {
        $sql = "SELECT p.id, p.sku, p.name, p.quantity, c.name as category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.quantity = 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

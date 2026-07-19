<?php
/**
 * Order Model
 * Grocery Store Management System
 */

namespace Models;

use PDO;
use Exception;

class Order {
    private PDO $conn;
    private string $table = "orders";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(array $filters = [], int $limit = 50, int $offset = 0): array {
        $sql = "SELECT o.*, c.full_name as customer_name, c.email as customer_email, c.phone as customer_phone
                FROM {$this->table} o
                LEFT JOIN customers c ON o.customer_id = c.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (o.order_number LIKE :search OR c.full_name LIKE :search)";
            $params['search'] = "%{$filters['search']}%";
        }

        if (!empty($filters['order_status'])) {
            $sql .= " AND o.order_status = :order_status";
            $params['order_status'] = $filters['order_status'];
        }

        if (!empty($filters['payment_status'])) {
            $sql .= " AND o.payment_status = :payment_status";
            $params['payment_status'] = $filters['payment_status'];
        }

        $sql .= " ORDER BY o.id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);

        foreach ($params as $key => $val) {
            $stmt->bindValue(":{$key}", $val);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(array $filters = []): int {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} o LEFT JOIN customers c ON o.customer_id = c.id WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (o.order_number LIKE :search OR c.full_name LIKE :search)";
            $params['search'] = "%{$filters['search']}%";
        }

        if (!empty($filters['order_status'])) {
            $sql .= " AND o.order_status = :order_status";
            $params['order_status'] = $filters['order_status'];
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }

    public function getDetails(int $id): ?array {
        $sql = "SELECT o.*, c.full_name as customer_name, c.email as customer_email, c.phone as customer_phone, c.address as customer_address
                FROM {$this->table} o
                LEFT JOIN customers c ON o.customer_id = c.id
                WHERE o.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch();

        if (!$order) {
            return null;
        }

        $itemSql = "SELECT oi.*, p.name as product_name, p.sku, p.unit
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    WHERE oi.order_id = :oid";
        $itemStmt = $this->conn->prepare($itemSql);
        $itemStmt->execute(['oid' => $id]);
        $order['items'] = $itemStmt->fetchAll();

        // Get payment details
        $paySql = "SELECT * FROM payments WHERE order_id = :oid LIMIT 1";
        $payStmt = $this->conn->prepare($paySql);
        $payStmt->execute(['oid' => $id]);
        $order['payment'] = $payStmt->fetch() ?: null;

        return $order;
    }

    public function create(array $data): array {
        $this->conn->beginTransaction();

        try {
            $orderNumber = 'ORD-' . rand(1000, 9999);
            $customerId = $data['customer_id'];
            $items = $data['items'] ?? [];
            $discount = (float)($data['discount'] ?? 0);
            $taxRate = (float)($data['tax_rate'] ?? 5.00); // 5% default
            $paymentMethod = $data['payment_method'] ?? 'Cash';

            if (empty($items)) {
                throw new Exception("Order items cannot be empty.");
            }

            $subtotal = 0;
            $orderItemsToInsert = [];

            foreach ($items as $item) {
                $pid = $item['product_id'];
                $qty = (int)$item['quantity'];

                // Get product
                $pStmt = $this->conn->prepare("SELECT id, price, quantity FROM products WHERE id = :id FOR UPDATE");
                $pStmt->execute(['id' => $pid]);
                $product = $pStmt->fetch();

                if (!$product) {
                    throw new Exception("Product ID {$pid} not found.");
                }

                if ($product['quantity'] < $qty) {
                    throw new Exception("Insufficient stock for product ID {$pid}. Available: {$product['quantity']}");
                }

                $unitPrice = (float)$product['price'];
                $itemSubtotal = $unitPrice * $qty;
                $subtotal += $itemSubtotal;

                $orderItemsToInsert[] = [
                    'product_id' => $pid,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $itemSubtotal
                ];

                // Deduct stock
                $newQty = $product['quantity'] - $qty;
                $status = ($newQty == 0) ? 'Out of Stock' : (($newQty <= 10) ? 'Low Stock' : 'In Stock');

                $uStmt = $this->conn->prepare("UPDATE products SET quantity = :qty, status = :st WHERE id = :id");
                $uStmt->execute(['qty' => $newQty, 'st' => $status, 'id' => $pid]);

                $invStmt = $this->conn->prepare("UPDATE inventory SET stock_quantity = :qty WHERE product_id = :pid");
                $invStmt->execute(['qty' => $newQty, 'pid' => $pid]);
            }

            $tax = round(($subtotal - $discount) * ($taxRate / 100), 2);
            $totalAmount = round($subtotal - $discount + $tax, 2);

            $orderSql = "INSERT INTO {$this->table} (order_number, customer_id, subtotal, discount, tax, total_amount, payment_method, payment_status, order_status)
                         VALUES (:order_num, :cid, :subtotal, :discount, :tax, :total, :pay_method, 'Paid', 'Completed')";
            $orderStmt = $this->conn->prepare($orderSql);
            $orderStmt->execute([
                'order_num' => $orderNumber,
                'cid' => $customerId,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $totalAmount,
                'pay_method' => $paymentMethod
            ]);

            $orderId = (int)$this->conn->lastInsertId();

            // Insert order items
            $itemInsert = $this->conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) VALUES (:oid, :pid, :qty, :unit, :sub)");
            foreach ($orderItemsToInsert as $oi) {
                $itemInsert->execute([
                    'oid' => $orderId,
                    'pid' => $oi['product_id'],
                    'qty' => $oi['quantity'],
                    'unit' => $oi['unit_price'],
                    'sub' => $oi['subtotal']
                ]);
            }

            // Insert Payment
            $payInsert = $this->conn->prepare("INSERT INTO payments (order_id, payment_method, payment_status, transaction_id, amount) VALUES (:oid, :pm, 'Completed', :txn, :amt)");
            $payInsert->execute([
                'oid' => $orderId,
                'pm' => $paymentMethod,
                'txn' => strtoupper($paymentMethod) . '-' . time() . rand(10, 99),
                'amt' => $totalAmount
            ]);

            $this->conn->commit();
            return [
                'success' => true,
                'order_id' => $orderId,
                'order_number' => $orderNumber,
                'total_amount' => $totalAmount
            ];
        } catch (Exception $e) {
            $this->conn->rollBack();
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function updateStatus(int $id, string $orderStatus, ?string $paymentStatus = null): bool {
        $sql = "UPDATE {$this->table} SET order_status = :ostatus";
        $params = ['id' => $id, 'ostatus' => $orderStatus];

        if ($paymentStatus !== null) {
            $sql .= ", payment_status = :pstatus";
            $params['pstatus'] = $paymentStatus;
        }

        $sql .= " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}

<?php
/**
 * Product Model
 * Grocery Store Management System
 */

namespace Models;

use PDO;

class Product {
    private PDO $conn;
    private string $table = "products";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(array $filters = [], int $limit = 50, int $offset = 0): array {
        $sql = "SELECT p.*, c.name as category_name, s.company_name as supplier_name
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN suppliers s ON p.supplier_id = s.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search OR p.sku LIKE :search OR p.barcode LIKE :search)";
            $params['search'] = "%{$filters['search']}%";
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = $filters['category_id'];
        }

        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params['status'] = $filters['status'];
        }

        $sql .= " ORDER BY p.id DESC LIMIT :limit OFFSET :offset";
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
        $sql = "SELECT COUNT(*) as total FROM {$this->table} p WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search OR p.sku LIKE :search OR p.barcode LIKE :search)";
            $params['search'] = "%{$filters['search']}%";
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = $filters['category_id'];
        }

        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params['status'] = $filters['status'];
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }

    public function getById(int $id): ?array {
        $sql = "SELECT p.*, c.name as category_name, s.company_name as supplier_name
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN suppliers s ON p.supplier_id = s.id
                WHERE p.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int {
        $sql = "INSERT INTO {$this->table} (
                    sku, barcode, name, description, category_id, supplier_id,
                    price, original_price, discount, quantity, min_threshold, unit,
                    image, rating, status, badge, icon, expiry_date, is_organic
                ) VALUES (
                    :sku, :barcode, :name, :description, :category_id, :supplier_id,
                    :price, :original_price, :discount, :quantity, :min_threshold, :unit,
                    :image, :rating, :status, :badge, :icon, :expiry_date, :is_organic
                )";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'sku' => $data['sku'],
            'barcode' => $data['barcode'] ?? null,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'category_id' => $data['category_id'],
            'supplier_id' => $data['supplier_id'] ?? null,
            'price' => $data['price'],
            'original_price' => $data['original_price'] ?? null,
            'discount' => $data['discount'] ?? 0.00,
            'quantity' => $data['quantity'] ?? 0,
            'min_threshold' => $data['min_threshold'] ?? 10,
            'unit' => $data['unit'] ?? '1 item',
            'image' => $data['image'] ?? 'default_product.png',
            'rating' => $data['rating'] ?? 5.00,
            'status' => $data['status'] ?? 'In Stock',
            'badge' => $data['badge'] ?? 'ORGANIC',
            'icon' => $data['icon'] ?? '🛍️',
            'expiry_date' => $data['expiry_date'] ?? null,
            'is_organic' => $data['is_organic'] ?? 1
        ]);
        $productId = (int)$this->conn->lastInsertId();

        // Also create matching inventory record
        $invSql = "INSERT INTO inventory (product_id, stock_quantity, min_threshold) VALUES (:product_id, :stock_quantity, :min_threshold)";
        $invStmt = $this->conn->prepare($invSql);
        $invStmt->execute([
            'product_id' => $productId,
            'stock_quantity' => $data['quantity'] ?? 0,
            'min_threshold' => $data['min_threshold'] ?? 10
        ]);

        return $productId;
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE {$this->table} SET
                    sku = :sku,
                    barcode = :barcode,
                    name = :name,
                    description = :description,
                    category_id = :category_id,
                    supplier_id = :supplier_id,
                    price = :price,
                    original_price = :original_price,
                    discount = :discount,
                    quantity = :quantity,
                    min_threshold = :min_threshold,
                    unit = :unit,
                    image = COALESCE(:image, image),
                    rating = :rating,
                    status = :status,
                    badge = :badge,
                    icon = :icon,
                    expiry_date = :expiry_date,
                    is_organic = :is_organic
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $result = $stmt->execute([
            'id' => $id,
            'sku' => $data['sku'],
            'barcode' => $data['barcode'] ?? null,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'category_id' => $data['category_id'],
            'supplier_id' => $data['supplier_id'] ?? null,
            'price' => $data['price'],
            'original_price' => $data['original_price'] ?? null,
            'discount' => $data['discount'] ?? 0.00,
            'quantity' => $data['quantity'] ?? 0,
            'min_threshold' => $data['min_threshold'] ?? 10,
            'unit' => $data['unit'] ?? '1 item',
            'image' => $data['image'] ?? null,
            'rating' => $data['rating'] ?? 5.00,
            'status' => $data['status'] ?? 'In Stock',
            'badge' => $data['badge'] ?? 'ORGANIC',
            'icon' => $data['icon'] ?? '🛍️',
            'expiry_date' => $data['expiry_date'] ?? null,
            'is_organic' => $data['is_organic'] ?? 1
        ]);

        // Sync with inventory
        $invSql = "UPDATE inventory SET stock_quantity = :qty, min_threshold = :min WHERE product_id = :product_id";
        $invStmt = $this->conn->prepare($invSql);
        $invStmt->execute([
            'qty' => $data['quantity'] ?? 0,
            'min' => $data['min_threshold'] ?? 10,
            'product_id' => $id
        ]);

        return $result;
    }

    public function delete(int $id): bool {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}

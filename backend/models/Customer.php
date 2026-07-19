<?php
/**
 * Customer Model
 * Grocery Store Management System
 */

namespace Models;

use PDO;

class Customer {
    private PDO $conn;
    private string $table = "customers";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(string $search = '', int $limit = 50, int $offset = 0): array {
        $sql = "SELECT c.*, COUNT(o.id) as total_orders, COALESCE(SUM(o.total_amount), 0) as total_spent
                FROM {$this->table} c
                LEFT JOIN orders o ON c.id = o.customer_id
                WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (c.full_name LIKE :search OR c.email LIKE :search OR c.customer_code LIKE :search OR c.phone LIKE :search)";
            $params['search'] = "%{$search}%";
        }

        $sql .= " GROUP BY c.id ORDER BY c.id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);

        foreach ($params as $key => $val) {
            $stmt->bindValue(":{$key}", $val);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(string $search = ''): int {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (full_name LIKE :search OR email LIKE :search OR customer_code LIKE :search OR phone LIKE :search)";
            $params['search'] = "%{$search}%";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }

    public function getById(int $id): ?array {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getCustomerOrders(int $customerId): array {
        $sql = "SELECT * FROM orders WHERE customer_id = :cid ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['cid' => $customerId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int {
        $sql = "INSERT INTO {$this->table} (customer_code, full_name, email, password_hash, phone, address, status)
                VALUES (:code, :name, :email, :pass, :phone, :address, :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'code' => $data['customer_code'] ?? ('CUST-' . rand(100, 999)),
            'name' => $data['full_name'],
            'email' => $data['email'],
            'pass' => isset($data['password']) ? password_hash($data['password'], PASSWORD_BCRYPT) : null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'status' => $data['status'] ?? 'Active'
        ]);
        return (int)$this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE {$this->table} SET
                full_name = :name,
                email = :email,
                phone = :phone,
                address = :address,
                status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'status' => $data['status'] ?? 'Active'
        ]);
    }

    public function delete(int $id): bool {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}

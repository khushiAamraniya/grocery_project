<?php
/**
 * Supplier Model
 * Grocery Store Management System
 */

namespace Models;

use PDO;

class Supplier {
    private PDO $conn;
    private string $table = "suppliers";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(string $search = '', int $limit = 50, int $offset = 0): array {
        $sql = "SELECT s.*, COUNT(p.id) as total_products
                FROM {$this->table} s
                LEFT JOIN products p ON s.id = p.supplier_id
                WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (s.company_name LIKE :search OR s.supplier_code LIKE :search OR s.contact_name LIKE :search OR s.email LIKE :search)";
            $params['search'] = "%{$search}%";
        }

        $sql .= " GROUP BY s.id ORDER BY s.id DESC LIMIT :limit OFFSET :offset";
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
            $sql .= " AND (company_name LIKE :search OR supplier_code LIKE :search OR contact_name LIKE :search)";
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

    public function getSupplierProducts(int $supplierId): array {
        $sql = "SELECT * FROM products WHERE supplier_id = :sid ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['sid' => $supplierId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int {
        $sql = "INSERT INTO {$this->table} (supplier_code, company_name, contact_name, email, phone, address, category, status)
                VALUES (:code, :company, :contact, :email, :phone, :address, :category, :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'code' => $data['supplier_code'] ?? ('SUP-' . rand(10, 99)),
            'company' => $data['company_name'],
            'contact' => $data['contact_name'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'category' => $data['category'] ?? null,
            'status' => $data['status'] ?? 'Active'
        ]);
        return (int)$this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE {$this->table} SET
                company_name = :company,
                contact_name = :contact,
                email = :email,
                phone = :phone,
                address = :address,
                category = :category,
                status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'company' => $data['company_name'],
            'contact' => $data['contact_name'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'category' => $data['category'] ?? null,
            'status' => $data['status'] ?? 'Active'
        ]);
    }

    public function delete(int $id): bool {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}

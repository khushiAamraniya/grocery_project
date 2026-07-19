<?php
/**
 * Category Model
 * Grocery Store Management System
 */

namespace Models;

use PDO;

class Category {
    private PDO $conn;
    private string $table = "categories";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(string $search = '', int $limit = 50, int $offset = 0): array {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (name LIKE :search OR category_code LIKE :search)";
            $params['search'] = "%{$search}%";
        }

        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";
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
            $sql .= " AND (name LIKE :search OR category_code LIKE :search)";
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

    public function create(array $data): int {
        $sql = "INSERT INTO {$this->table} (category_code, name, description, tag, icon, stock_percent, status)
                VALUES (:category_code, :name, :description, :tag, :icon, :stock_percent, :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'category_code' => $data['category_code'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'tag' => $data['tag'] ?? 'ORGANIC',
            'icon' => $data['icon'] ?? '🍎',
            'stock_percent' => $data['stock_percent'] ?? 100,
            'status' => $data['status'] ?? 'Active'
        ]);
        return (int)$this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE {$this->table} SET
                category_code = :category_code,
                name = :name,
                description = :description,
                tag = :tag,
                icon = :icon,
                stock_percent = :stock_percent,
                status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'category_code' => $data['category_code'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'tag' => $data['tag'] ?? 'ORGANIC',
            'icon' => $data['icon'] ?? '🍎',
            'stock_percent' => $data['stock_percent'] ?? 100,
            'status' => $data['status'] ?? 'Active'
        ]);
    }

    public function delete(int $id): bool {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}

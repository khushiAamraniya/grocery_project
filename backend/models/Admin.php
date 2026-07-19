<?php
/**
 * Admin Model
 * Grocery Store Management System
 */

namespace Models;

use PDO;

class Admin {
    private PDO $conn;
    private string $table = "admins";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function findByEmailOrUsername(string $identifier): ?array {
        $sql = "SELECT * FROM {$this->table} WHERE (email = :ident OR username = :ident) AND status = 'Active' LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['ident' => $identifier]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array {
        $sql = "SELECT id, full_name, username, email, role, status, created_at FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
}

<?php
/**
 * Supplier Controller
 * Grocery Store Management System
 */

namespace Controllers;

use Config\Database;
use Models\Supplier;
use Helpers\Response;
use Helpers\Validator;

class SupplierController {
    private Supplier $supplierModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->supplierModel = new Supplier($db);
    }

    public function index(): void {
        $search = isset($_GET['search']) ? Validator::sanitize($_GET['search']) : '';
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 10;
        $offset = ($page - 1) * $limit;

        $suppliers = $this->supplierModel->getAll($search, $limit, $offset);
        $total = $this->supplierModel->countAll($search);

        Response::success("Suppliers retrieved successfully", [
            'suppliers' => $suppliers,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }

    public function show(int $id): void {
        $supplier = $this->supplierModel->getById($id);
        if (!$supplier) {
            Response::error("Supplier not found", null, 404);
        }
        $products = $this->supplierModel->getSupplierProducts($id);
        $supplier['products'] = $products;

        Response::success("Supplier details retrieved", ['supplier' => $supplier]);
    }

    public function store(): void {
        $input = Validator::getJsonInput();
        $errors = Validator::validateRequired($input, ['company_name']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $id = $this->supplierModel->create([
            'supplier_code' => isset($input['supplier_code']) ? Validator::sanitize($input['supplier_code']) : ('SUP-' . rand(10, 99)),
            'company_name' => Validator::sanitize($input['company_name']),
            'contact_name' => isset($input['contact_name']) ? Validator::sanitize($input['contact_name']) : null,
            'email' => isset($input['email']) ? Validator::sanitize($input['email']) : null,
            'phone' => isset($input['phone']) ? Validator::sanitize($input['phone']) : null,
            'address' => isset($input['address']) ? Validator::sanitize($input['address']) : null,
            'category' => isset($input['category']) ? Validator::sanitize($input['category']) : null,
            'status' => isset($input['status']) ? Validator::sanitize($input['status']) : 'Active'
        ]);

        Response::success("Supplier created successfully", ['id' => $id], 201);
    }

    public function update(int $id): void {
        $existing = $this->supplierModel->getById($id);
        if (!$existing) {
            Response::error("Supplier not found", null, 404);
        }

        $input = Validator::getJsonInput();
        $errors = Validator::validateRequired($input, ['company_name']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $updated = $this->supplierModel->update($id, [
            'company_name' => Validator::sanitize($input['company_name']),
            'contact_name' => isset($input['contact_name']) ? Validator::sanitize($input['contact_name']) : null,
            'email' => isset($input['email']) ? Validator::sanitize($input['email']) : null,
            'phone' => isset($input['phone']) ? Validator::sanitize($input['phone']) : null,
            'address' => isset($input['address']) ? Validator::sanitize($input['address']) : null,
            'category' => isset($input['category']) ? Validator::sanitize($input['category']) : null,
            'status' => isset($input['status']) ? Validator::sanitize($input['status']) : 'Active'
        ]);

        if ($updated) {
            Response::success("Supplier updated successfully");
        } else {
            Response::error("Failed to update supplier", null, 500);
        }
    }

    public function destroy(int $id): void {
        $existing = $this->supplierModel->getById($id);
        if (!$existing) {
            Response::error("Supplier not found", null, 404);
        }

        if ($this->supplierModel->delete($id)) {
            Response::success("Supplier deleted successfully");
        } else {
            Response::error("Failed to delete supplier", null, 500);
        }
    }
}

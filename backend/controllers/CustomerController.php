<?php
/**
 * Customer Controller
 * Grocery Store Management System
 */

namespace Controllers;

use Config\Database;
use Models\Customer;
use Helpers\Response;
use Helpers\Validator;

class CustomerController {
    private Customer $customerModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->customerModel = new Customer($db);
    }

    public function index(): void {
        $search = isset($_GET['search']) ? Validator::sanitize($_GET['search']) : '';
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 10;
        $offset = ($page - 1) * $limit;

        $customers = $this->customerModel->getAll($search, $limit, $offset);
        $total = $this->customerModel->countAll($search);

        Response::success("Customers retrieved successfully", [
            'customers' => $customers,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }

    public function show(int $id): void {
        $customer = $this->customerModel->getById($id);
        if (!$customer) {
            Response::error("Customer not found", null, 404);
        }
        $orders = $this->customerModel->getCustomerOrders($id);
        $customer['orders'] = $orders;

        Response::success("Customer details retrieved", ['customer' => $customer]);
    }

    public function store(): void {
        $input = Validator::getJsonInput();
        $errors = Validator::validateRequired($input, ['full_name', 'email']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $id = $this->customerModel->create([
            'customer_code' => isset($input['customer_code']) ? Validator::sanitize($input['customer_code']) : ('CUST-' . rand(100, 999)),
            'full_name' => Validator::sanitize($input['full_name']),
            'email' => Validator::sanitize($input['email']),
            'password' => $input['password'] ?? null,
            'phone' => isset($input['phone']) ? Validator::sanitize($input['phone']) : null,
            'address' => isset($input['address']) ? Validator::sanitize($input['address']) : null,
            'status' => isset($input['status']) ? Validator::sanitize($input['status']) : 'Active'
        ]);

        Response::success("Customer created successfully", ['id' => $id], 201);
    }

    public function update(int $id): void {
        $existing = $this->customerModel->getById($id);
        if (!$existing) {
            Response::error("Customer not found", null, 404);
        }

        $input = Validator::getJsonInput();
        $errors = Validator::validateRequired($input, ['full_name', 'email']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $updated = $this->customerModel->update($id, [
            'full_name' => Validator::sanitize($input['full_name']),
            'email' => Validator::sanitize($input['email']),
            'phone' => isset($input['phone']) ? Validator::sanitize($input['phone']) : null,
            'address' => isset($input['address']) ? Validator::sanitize($input['address']) : null,
            'status' => isset($input['status']) ? Validator::sanitize($input['status']) : 'Active'
        ]);

        if ($updated) {
            Response::success("Customer updated successfully");
        } else {
            Response::error("Failed to update customer", null, 500);
        }
    }

    public function destroy(int $id): void {
        $existing = $this->customerModel->getById($id);
        if (!$existing) {
            Response::error("Customer not found", null, 404);
        }

        if ($this->customerModel->delete($id)) {
            Response::success("Customer deleted successfully");
        } else {
            Response::error("Failed to delete customer", null, 500);
        }
    }
}

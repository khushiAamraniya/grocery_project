<?php
/**
 * Order Controller
 * Grocery Store Management System
 */

namespace Controllers;

use Config\Database;
use Models\Order;
use Helpers\Response;
use Helpers\Validator;

class OrderController {
    private Order $orderModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->orderModel = new Order($db);
    }

    public function index(): void {
        $filters = [
            'search' => isset($_GET['search']) ? Validator::sanitize($_GET['search']) : '',
            'order_status' => isset($_GET['order_status']) ? Validator::sanitize($_GET['order_status']) : '',
            'payment_status' => isset($_GET['payment_status']) ? Validator::sanitize($_GET['payment_status']) : ''
        ];
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 10;
        $offset = ($page - 1) * $limit;

        $orders = $this->orderModel->getAll($filters, $limit, $offset);
        $total = $this->orderModel->countAll($filters);

        Response::success("Orders retrieved successfully", [
            'orders' => $orders,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }

    public function show(int $id): void {
        $details = $this->orderModel->getDetails($id);
        if (!$details) {
            Response::error("Order not found", null, 404);
        }
        Response::success("Order details & invoice retrieved", ['order' => $details]);
    }

    public function store(): void {
        $input = Validator::getJsonInput();
        $errors = Validator::validateRequired($input, ['customer_id', 'items']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $result = $this->orderModel->create([
            'customer_id' => (int)$input['customer_id'],
            'items' => $input['items'],
            'discount' => isset($input['discount']) ? (float)$input['discount'] : 0,
            'tax_rate' => isset($input['tax_rate']) ? (float)$input['tax_rate'] : 5.00,
            'payment_method' => isset($input['payment_method']) ? Validator::sanitize($input['payment_method']) : 'Cash'
        ]);

        if ($result['success']) {
            Response::success("Order created successfully", $result, 201);
        } else {
            Response::error("Failed to create order: " . $result['message'], null, 400);
        }
    }

    public function updateStatus(int $id): void {
        $input = Validator::getJsonInput();
        $errors = Validator::validateRequired($input, ['order_status']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $orderStatus = Validator::sanitize($input['order_status']);
        $paymentStatus = isset($input['payment_status']) ? Validator::sanitize($input['payment_status']) : null;

        if (!in_array($orderStatus, ['Pending', 'Completed', 'Cancelled'], true)) {
            Response::error("Invalid order status. Allowed: Pending, Completed, Cancelled", null, 422);
        }

        $updated = $this->orderModel->updateStatus($id, $orderStatus, $paymentStatus);

        if ($updated) {
            Response::success("Order status updated successfully");
        } else {
            Response::error("Failed to update order status", null, 500);
        }
    }

    public function destroy(int $id): void {
        if ($this->orderModel->delete($id)) {
            Response::success("Order deleted successfully");
        } else {
            Response::error("Failed to delete order", null, 500);
        }
    }
}

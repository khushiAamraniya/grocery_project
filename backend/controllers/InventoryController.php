<?php
/**
 * Inventory Controller
 * Grocery Store Management System
 */

namespace Controllers;

use Config\Database;
use Models\Inventory;
use Helpers\Response;
use Helpers\Validator;
use Middleware\Auth;

class InventoryController {
    private Inventory $inventoryModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->inventoryModel = new Inventory($db);
    }

    public function index(): void {
        $list = $this->inventoryModel->getInventoryList();
        $lowStock = $this->inventoryModel->getLowStockAlerts();
        $outOfStock = $this->inventoryModel->getOutOfStockAlerts();

        Response::success("Inventory data retrieved", [
            'inventory' => $list,
            'alerts' => [
                'low_stock' => $lowStock,
                'out_of_stock' => $outOfStock,
                'low_stock_count' => count($lowStock),
                'out_of_stock_count' => count($outOfStock)
            ]
        ]);
    }

    public function adjust(): void {
        $input = Validator::getJsonInput();
        $errors = Validator::validateRequired($input, ['product_id', 'change_type', 'quantity']);

        if (!empty($errors)) {
            Response::error("Validation failed", $errors, 422);
        }

        $productId = (int)$input['product_id'];
        $changeType = Validator::sanitize($input['change_type']);
        $quantity = (int)$input['quantity'];
        $reason = isset($input['reason']) ? Validator::sanitize($input['reason']) : 'Manual Stock Adjustment';
        $createdBy = Auth::getAdminId();

        if (!in_array($changeType, ['Increase', 'Decrease', 'Adjustment'], true)) {
            Response::error("Invalid change_type. Allowed: Increase, Decrease, Adjustment", null, 422);
        }

        $success = $this->inventoryModel->adjustStock($productId, $changeType, $quantity, $reason, $createdBy);

        if ($success) {
            Response::success("Stock updated successfully");
        } else {
            Response::error("Failed to adjust stock", null, 500);
        }
    }

    public function history(): void {
        $productId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
        $history = $this->inventoryModel->getStockHistory($productId);
        Response::success("Stock history retrieved", ['history' => $history]);
    }
}

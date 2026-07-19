<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validator.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../models/Inventory.php';
require_once __DIR__ . '/../../controllers/InventoryController.php';

use Controllers\InventoryController;

$controller = new InventoryController();
$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($method) {
    case 'GET':
        if ($action === 'history') {
            $controller->history();
        } else {
            $controller->index();
        }
        break;
    case 'POST':
        $controller->adjust();
        break;
    default:
        \Helpers\Response::error("Method not allowed", null, 405);
}

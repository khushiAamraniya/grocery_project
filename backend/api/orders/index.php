<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validator.php';
require_once __DIR__ . '/../../models/Order.php';
require_once __DIR__ . '/../../controllers/OrderController.php';

use Controllers\OrderController;

$controller = new OrderController();
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    case 'GET':
        if ($id) {
            $controller->show($id);
        } else {
            $controller->index();
        }
        break;
    case 'POST':
        $controller->store();
        break;
    case 'PUT':
    case 'PATCH':
        if ($id) {
            $controller->updateStatus($id);
        } else {
            \Helpers\Response::error("Order ID required for status update", null, 400);
        }
        break;
    case 'DELETE':
        if ($id) {
            $controller->destroy($id);
        } else {
            \Helpers\Response::error("Order ID required for deletion", null, 400);
        }
        break;
    default:
        \Helpers\Response::error("Method not allowed", null, 405);
}

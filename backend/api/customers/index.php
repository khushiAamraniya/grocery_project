<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validator.php';
require_once __DIR__ . '/../../models/Customer.php';
require_once __DIR__ . '/../../controllers/CustomerController.php';

use Controllers\CustomerController;

$controller = new CustomerController();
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
            $controller->update($id);
        } else {
            \Helpers\Response::error("Customer ID required for update", null, 400);
        }
        break;
    case 'DELETE':
        if ($id) {
            $controller->destroy($id);
        } else {
            \Helpers\Response::error("Customer ID required for deletion", null, 400);
        }
        break;
    default:
        \Helpers\Response::error("Method not allowed", null, 405);
}

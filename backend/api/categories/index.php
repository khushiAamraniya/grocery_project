<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validator.php';
require_once __DIR__ . '/../../models/Category.php';
require_once __DIR__ . '/../../controllers/CategoryController.php';

use Controllers\CategoryController;

$controller = new CategoryController();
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
            \Helpers\Response::error("Category ID required for update", null, 400);
        }
        break;
    case 'DELETE':
        if ($id) {
            $controller->destroy($id);
        } else {
            \Helpers\Response::error("Category ID required for deletion", null, 400);
        }
        break;
    default:
        \Helpers\Response::error("Method not allowed", null, 405);
}

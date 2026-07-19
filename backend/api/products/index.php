<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validator.php';
require_once __DIR__ . '/../../helpers/upload.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../controllers/ProductController.php';

use Controllers\ProductController;

$controller = new ProductController();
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
        if ($id && isset($_POST['_method']) && $_POST['_method'] === 'PUT') {
            $controller->update($id);
        } else {
            $controller->store();
        }
        break;
    case 'PUT':
    case 'PATCH':
        if ($id) {
            $controller->update($id);
        } else {
            \Helpers\Response::error("Product ID required for update", null, 400);
        }
        break;
    case 'DELETE':
        if ($id) {
            $controller->destroy($id);
        } else {
            \Helpers\Response::error("Product ID required for deletion", null, 400);
        }
        break;
    default:
        \Helpers\Response::error("Method not allowed", null, 405);
}
